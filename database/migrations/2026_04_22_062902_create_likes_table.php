<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('likes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('post_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->timestamps();

            // ── Unique constraint ─────────────────────────────
            // One user → one like per post
            $table->unique(['user_id', 'post_id']);

            // ── Indexes ───────────────────────────────────────
            $table->index('post_id'); // Post likes count fast
            $table->index('user_id'); // User liked posts fast
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('likes');
    }
};
