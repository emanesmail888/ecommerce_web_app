<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Customer <-> admin chat. A conversation belongs to one customer and is
 * (optionally) about one product; any admin can answer it.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('subject')->nullable();
            $table->string('status', 20)->default('open');          // open | closed
            $table->timestamp('last_message_at')->nullable();
            $table->unsignedInteger('admin_unread')->default(0);   // messages the admins haven't read
            $table->unsignedInteger('user_unread')->default(0);    // messages the customer hasn't read
            $table->timestamps();

            $table->unique(['user_id', 'product_id'], 'conversations_user_product_unique');
            $table->index(['status', 'last_message_at'], 'conversations_status_last_index');
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->boolean('is_admin')->default(false);
            $table->text('body');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            // Polling query: WHERE conversation_id = ? AND id > ? ORDER BY id
            $table->index(['conversation_id', 'id'], 'messages_conversation_id_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
        Schema::dropIfExists('conversations');
    }
};
