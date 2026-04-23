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
        Schema::create('comments', function (Blueprint $table) {
            $table->id();

            // ── Foreign Keys ──────────────────────────────────
            $table->foreignId('post_id')
                  ->constrained()
                  ->cascadeOnDelete(); // Post delete → comments delete

            $table->foreignId('user_id')
                  ->nullable()          // Guest comments support
                  ->constrained()
                  ->nullOnDelete();     // User delete → comment stays (user_id = null)

            // ── Nested Comments (Self-referencing) ────────────
            // parent_id = null → top-level comment
            // parent_id = X   → reply to comment X
            $table->foreignId('parent_id')
                  ->nullable()
                  ->constrained('comments')
                  ->cascadeOnDelete(); // Parent delete → replies delete

            // ── Content ───────────────────────────────────────
            $table->text('body');

            // ── Moderation ────────────────────────────────────
            $table->boolean('is_approved')->default(false);

            // ── Guest Support ─────────────────────────────────
            // Login இல்லாத users comment செய்யலாம்
            $table->string('guest_name')->nullable();
            $table->string('guest_email')->nullable();

            $table->timestamps();

            // ── Indexes ───────────────────────────────────────
            $table->index('post_id');                    // Post comments load
            $table->index('user_id');                    // User comments load
            $table->index('parent_id');                  // Replies load
            $table->index(['post_id', 'is_approved']);   // Approved comments query
            $table->index(['post_id', 'parent_id']);     // Top-level comments query
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
