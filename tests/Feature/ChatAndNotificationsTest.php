<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatAndNotificationsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_customer_asks_about_a_product_and_admin_replies(): void
    {
        $customer = User::where('email', 'customer@example.com')->first();
        $admin = User::admins()->first();

        // customer asks from the product page
        $this->actingAs($customer)->post('/chat/start/2', ['body' => 'Is size L available?'])
            ->assertRedirect();
        $conversation = Conversation::firstOrFail();
        $this->assertSame(2, $conversation->product_id);
        $this->assertSame(1, $conversation->admin_unread);

        // admin gets ONE notification even if the customer sends more
        $this->actingAs($customer)->postJson("/chat/{$conversation->id}/messages", ['body' => 'And in black?'])->assertCreated();
        $this->assertSame(1, $admin->unreadNotifications()->count());

        $this->actingAs($admin)->getJson('/admin/notifications/feed')
            ->assertOk()->assertJsonPath('unread', 1)->assertJsonPath('chats', 1);

        // admin opens + replies
        $this->actingAs($admin)->get("/admin/chat/{$conversation->id}")->assertOk()->assertSee('Is size L available?');
        $this->assertSame(0, $conversation->fresh()->admin_unread);
        $this->actingAs($admin)->postJson("/admin/chat/{$conversation->id}/messages", ['body' => 'Yes, both!'])
            ->assertCreated()->assertJsonPath('message.is_admin', true);

        // customer polls and receives the reply
        $this->actingAs($customer)->getJson("/chat/{$conversation->id}/messages?after=2")
            ->assertOk()->assertJsonCount(1, 'messages')->assertJsonPath('messages.0.body', 'Yes, both!');
        $this->assertSame(0, $conversation->fresh()->user_unread);
    }

    public function test_customers_cannot_read_other_peoples_conversations(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($owner)->post('/chat/start/1', ['body' => 'hello']);
        $conversation = Conversation::firstOrFail();

        $this->actingAs($other)->get("/chat/{$conversation->id}")->assertForbidden();
        $this->actingAs($other)->getJson("/chat/{$conversation->id}/messages")->assertForbidden();
        $this->actingAs($other)->postJson("/chat/{$conversation->id}/messages", ['body' => 'hi'])->assertForbidden();
    }

    public function test_non_admins_cannot_open_the_admin_panel(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get('/admin')->assertRedirect('/');
    }

    public function test_contact_form_and_reviews_notify_admins(): void
    {
        $admin = User::admins()->first();
        $customer = User::where('email', 'customer@example.com')->first();

        $this->post('/contact', ['name' => 'Sara', 'surname' => 'Ali', 'email' => 'sara@example.com', 'message' => 'Hi!'])->assertRedirect();
        $this->actingAs($customer)->post('/reviews/2', ['rate' => 5, 'review' => 'Lovely'])->assertRedirect();

        $this->assertSame(2, $admin->unreadNotifications()->count());

        $notification = $admin->notifications()->first();
        $this->actingAs($admin)->get("/admin/notifications/{$notification->id}")->assertRedirect();
        $this->assertSame(1, $admin->fresh()->unreadNotifications()->count());
    }

    public function test_admin_pages_render_in_both_languages(): void
    {
        $admin = User::admins()->first();
        $this->actingAs(User::where('email', 'customer@example.com')->first())->post('/chat/start/2', ['body' => 'Q']);

        foreach (['/admin', '/admin/product', '/admin/product/create', '/admin/product/2/edit', '/admin/category',
                  '/admin/category/1/edit', '/admin/category/1/edit?type=sub', '/admin/addProperty/1', '/admin/editProperty/1',
                  '/admin/orders', '/admin/chat', '/admin/chat/1', '/admin/notifications', '/admin/contacts'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
            $this->actingAs($admin)->withSession(['locale' => 'ar'])->get($url)->assertOk()->assertSee('dir="rtl"', false);
        }
    }
}
