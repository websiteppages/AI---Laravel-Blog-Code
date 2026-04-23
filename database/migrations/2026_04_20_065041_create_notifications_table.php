<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {



            // UUID primary key (string)
            $table->uuid('id')->primary();

            //$table->morphs('notifiable');// creates notifiable_type + notifiable_id
            // or
            // Polymorphic — User, Admin, any model-க்கு notifications
            $table->string('notifiable_type');  // App\Models\User
            $table->unsignedBigInteger('notifiable_id'); // user id

            // Notification class name
            // App\Notifications\PostLiked
            $table->string('type');

            // JSON data — notification content
            // ['type' => 'post_liked', 'icon' => '❤️', 'message' => '...']
            $table->text('data');

            // null = unread, timestamp = read
            $table->timestamp('read_at')->nullable();

            $table->timestamps();

            // ── Indexes ───────────────────────────────────────
            $table->index(
                ['notifiable_type', 'notifiable_id'],
                'notifiable_index'
            );
            $table->index('read_at'); // Unread count query

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
