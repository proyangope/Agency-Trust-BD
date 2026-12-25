<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultation_leads', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->id('lead_id');
            $table->foreignId('client_user_id')
                ->constrained('users', 'user_id')
                ->cascadeOnDelete();
            $table->foreignId('agency_id')
                ->constrained('agencies', 'agency_id')
                ->cascadeOnDelete();

            $table->enum('client_type', ['STUDENT', 'WORKER'])->index();
            $table->enum('status', ['NEW', 'VIEWED', 'CONTACTED'])
                ->default('NEW')
                ->index();
            $table->json('profile_snapshot')->nullable();
            $table->timestamp('viewed_at')->nullable();
            $table->timestamp('contacted_at')->nullable();

            $table->timestamps();

            $table->unique(['client_user_id', 'agency_id'], 'unique_client_agency_lead');
            $table->index(['agency_id', 'status']);
            $table->index(['client_user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultation_leads');
    }
};
