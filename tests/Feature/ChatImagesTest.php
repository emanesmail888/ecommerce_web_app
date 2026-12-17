<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ChatImagesTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;
    private User $admin;
    private Conversation $conversation;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->customer = User::where('email', 'customer@example.com')->first();
        $this->admin = User::admins()->first();
        $this->actingAs($this->customer)->post('/chat/start/2', ['body' => 'Is this the real color?']);
        $this->conversation = Conversation::firstOrFail();
    }

    public function test_customer_and_admin_can_send_images_converted_to_webp(): void
    {
        // customer: image only
        $this->actingAs($this->customer)
            ->post("/chat/{$this->conversation->id}/messages", ['image' => UploadedFile::fake()->image('my photo.jpg', 1600, 1200)], ['Accept' => 'application/json'])
            ->assertCreated()
            ->assertJsonPath('message.body', null);

        // admin: text + image
        $this->actingAs($this->admin)
            ->post("/admin/chat/{$this->conversation->id}/messages", ['body' => 'Here is a real photo', 'image' => UploadedFile::fake()->image('real.png', 800, 1000)], ['Accept' => 'application/json'])
            ->assertCreated()
            ->assertJsonPath('message.body', 'Here is a real photo');

        $images = Message::whereNotNull('image')->pluck('image');
        $this->assertCount(2, $images);
        foreach ($images as $file) {
            $this->assertStringEndsWith('.webp', $file);
            $this->assertFileExists(public_path('images/chat/'.$file));
            $this->assertFileExists(public_path('images/chat/thumbs/'.$file));
            $this->assertSame('image/webp', getimagesize(public_path('images/chat/'.$file))['mime']);
        }

        // customer receives the admin's image when polling
        $this->actingAs($this->customer)->getJson("/chat/{$this->conversation->id}/messages?after=2")
            ->assertOk()
            ->assertJsonPath('messages.0.body', 'Here is a real photo')
            ->assertJsonPath('messages.0.thumb', fn ($url) => str_contains($url, '/images/chat/thumbs/'));

        // pages render the image bubbles and the list preview
        $this->actingAs($this->customer)->get("/chat/{$this->conversation->id}")->assertOk()->assertSee('images/chat/thumbs/', false);
        $this->actingAs($this->admin)->get("/admin/chat/{$this->conversation->id}")->assertOk()->assertSee('data-lightbox', false);
    }

    public function test_empty_message_and_non_images_are_rejected(): void
    {
        $url = "/chat/{$this->conversation->id}/messages";

        $this->actingAs($this->customer)->postJson($url, [])->assertUnprocessable()->assertJsonValidationErrors('body');
        $this->actingAs($this->customer)
            ->post($url, ['image' => UploadedFile::fake()->create('virus.pdf', 10, 'application/pdf')], ['Accept' => 'application/json'])
            ->assertUnprocessable()->assertJsonValidationErrors('image');
        $this->actingAs($this->customer)
            ->post($url, ['image' => UploadedFile::fake()->image('huge.jpg')->size(6000)], ['Accept' => 'application/json'])
            ->assertUnprocessable()->assertJsonValidationErrors('image');
    }

    public function test_admin_notification_for_an_image_only_message(): void
    {
        $this->actingAs($this->admin)->get("/admin/chat/{$this->conversation->id}"); // read the first one
        $this->admin->notifications()->delete();

        $this->actingAs($this->customer)
            ->post("/chat/{$this->conversation->id}/messages", ['image' => UploadedFile::fake()->image('a.jpg')], ['Accept' => 'application/json'])
            ->assertCreated();

        $this->actingAs($this->admin)->getJson('/admin/notifications/feed')
            ->assertJsonPath('items.0.body', fn ($text) => str_contains($text, 'Photo'));
    }

    protected function tearDown(): void
    {
        File::deleteDirectory(public_path('images/chat'));
        parent::tearDown();
    }
}
