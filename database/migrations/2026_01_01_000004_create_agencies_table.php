<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agencies', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->id('agency_id');
            $table->foreignId('user_id')
                ->unique()
                ->constrained('users', 'user_id')
                ->cascadeOnDelete();

            // Public Business Information
            $table->string('agency_name', 180)->index();
            $table->string('logo_path', 255)->nullable();
            $table->string('city', 100)->nullable()->index();
            $table->text('office_address')->nullable();
            $table->string('google_maps_url', 500)->nullable();
            $table->string('whatsapp_no', 30)->nullable();
            $table->string('phone_no', 30)->nullable();
            $table->text('description')->nullable();
            $table->json('services')->nullable(); // ["Study Abroad", "Work Permit", "Tourist Visa"]
            $table->json('target_countries')->nullable(); // ["UK", "Canada", "Saudi Arabia", ...]

            // Confidential Verification Documents (Stored on private disk; Admin-only access)
            $table->string('trade_license_doc', 255)->nullable();
            $table->string('owner_nid_doc', 255)->nullable();
            $table->string('office_photo_doc', 255)->nullable();
            $table->string('bmet_rl_no', 80)->nullable()->index();
            $table->string('bmet_rl_doc', 255)->nullable();
            $table->string('mocat_atab_no', 80)->nullable();
            $table->string('mocat_atab_doc', 255)->nullable();

            // Verification & Trust Score State
            $table->enum('status', ['PENDING', 'APPROVED', 'REJECTED', 'SUSPENDED', 'BLACKLISTED'])
                ->default('PENDING')
                ->index();
            $table->text('rejection_reason')->nullable();
            $table->boolean('base_docs_verified')->default(false); // +50%
            $table->boolean('regulatory_verified')->default(false); // +20%
            $table->unsignedTinyInteger('penalty_deduction')->default(0); // Admin scam deduction
            $table->unsignedTinyInteger('trust_score')->default(0)->index(); // 0-100
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users', 'user_id')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['status', 'trust_score']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agencies');
    }
};
