<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->id('review_id');
            $table->foreignId('client_user_id')
                ->constrained('users', 'user_id')
                ->cascadeOnDelete();
            $table->foreignId('agency_id')
                ->constrained('agencies', 'agency_id')
                ->cascadeOnDelete();

            $table->unsignedTinyInteger('rating'); // 1-5
            $table->text('review_text');
            $table->string('proof_doc', 255); // Private storage path: receipt, visa copy, or official letter
            $table->enum('status', ['PENDING', 'APPROVED', 'REJECTED'])
                ->default('PENDING')
                ->index();
            $table->text('admin_note')->nullable();

            // Agencies can submit ONE official public reply; delete/hide is strictly disabled
            $table->text('agency_reply')->nullable();
            $table->timestamp('replied_at')->nullable();
            $table->timestamp('moderated_at')->nullable();
            $table->foreignId('moderated_by')
                ->nullable()
                ->constrained('users', 'user_id')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['agency_id', 'status']);
            $table->index(['client_user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
