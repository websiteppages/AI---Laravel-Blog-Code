<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('post_reports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('post_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained()
                  ->nullOnDelete();

            // spam | inappropriate | copyright | misinformation | other
            $table->string('reason');
            $table->text('description')->nullable();

            // pending | reviewed | dismissed | actioned
            $table->string('status')->default('pending');
            $table->text('admin_notes')->nullable();
            $table->foreignId('reviewed_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();

            // Guest report info
            $table->string('reporter_email')->nullable();
            $table->string('reporter_ip')->nullable();

            $table->timestamps();

            // One user → one report per post
            $table->unique(['post_id', 'user_id']);

            $table->index('status');
            $table->index('post_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('post_reports');
    }
};
