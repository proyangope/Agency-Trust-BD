<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scam_reports', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->id('report_id');
            $table->foreignId('reporter_user_id')
                ->constrained('users', 'user_id')
                ->cascadeOnDelete();
            $table->foreignId('agency_id')
                ->constrained('agencies', 'agency_id')
                ->cascadeOnDelete();

            $table->text('reason');
            $table->string('evidence_doc', 255)->nullable(); // Private storage path
            $table->enum('status', ['PENDING', 'REVIEWED', 'ACTION_TAKEN', 'DISMISSED'])
                ->default('PENDING')
                ->index();
            $table->string('admin_action', 60)->nullable(); // DEDUCT_SCORE, SUSPEND, BLACKLIST, DISMISS
            $table->text('admin_note')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->foreignId('resolved_by')
                ->nullable()
                ->constrained('users', 'user_id')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['agency_id', 'status']);
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scam_reports');
    }
};
