<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('follows', function (Blueprint $table) {
            $table->id();

            // following_id → யாரை follow செய்கிறோம்
            $table->foreignId('following_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // follower_id → யார் follow செய்கிறார்
            $table->foreignId('follower_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->timestamps();

            // ── Unique constraint ─────────────────────────────
            // A → B follow ஒரு முறை மட்டும்
            $table->unique(['following_id', 'follower_id']);

            // ── Indexes ───────────────────────────────────────
            $table->index('following_id'); // Followers count fast
            $table->index('follower_id');  // Following list fast
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('follows');
    }
};
