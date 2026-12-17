<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatFollowUpTest extends TestCase
{
    use RefreshDatabase;

    public function test_back_and_forth_after_first_reply(): void
    {
        $this->seed(DatabaseSeeder::class);
        $customer = User::where('email', 'customer@example.com')->first();
        $admin = User::admins()->first();

        $this->actingAs($customer)->post('/chat/start/2', ['body' => 'Q1']);
        $c = Conversation::firstOrFail();

        $this->actingAs($admin)->postJson("/admin/chat/{$c->id}/messages", ['body' => 'A1'])->assertCreated();
        $this->actingAs($admin)->postJson("/admin/chat/{$c->id}/messages", ['body' => 'A2 details'])->assertCreated();
        $this->actingAs($customer)->postJson("/chat/{$c->id}/messages", ['body' => 'Q2'])->assertCreated();
        $this->actingAs($admin)->postJson("/admin/chat/{$c->id}/messages", ['body' => 'A3'])->assertCreated();
        $this->assertSame(5, $c->messages()->count());
    }
}
