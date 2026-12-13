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
        Schema::create('student_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('target_country')->nullable();
            $table->string('expected_intake')->nullable();
            $table->decimal('budget', 12, 2)->nullable();
            $table->string('intended_major')->nullable();
            $table->string('funding_interest')->nullable();
            $table->string('latest_degree')->nullable();
            $table->string('institution_name')->nullable();
            $table->decimal('ssc_gpa', 4, 2)->nullable();
            $table->decimal('hsc_gpa', 4, 2)->nullable();
            $table->decimal('cgpa', 4, 2)->nullable();
            $table->year('graduation_year')->nullable();
            $table->string('test_type')->nullable();
            $table->decimal('ielts_score', 3, 1)->nullable();
            $table->string('moi_status')->nullable();
            $table->string('study_gap')->nullable();
            $table->string('current_occupation')->nullable();
            $table->string('passport_status')->nullable();
            $table->string('current_city')->nullable();
            $table->text('additional_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('worker_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('preferred_country')->nullable();
            $table->string('job_skill')->nullable();
            $table->string('experience')->nullable();
            $table->string('passport_status')->nullable();
            $table->timestamps();
        });

        Schema::create('agencies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('agency_name');
            $table->string('slug')->unique();
            $table->text('office_address')->nullable();
            $table->string('maps_link')->nullable();
            $table->string('whatsapp_no')->nullable();
            $table->string('phone')->nullable();
            $table->string('logo')->nullable();
            $table->json('services')->nullable();
            $table->json('target_countries')->nullable();
            $table->string('trade_license_doc')->nullable();
            $table->string('owner_nid_doc')->nullable();
            $table->string('office_photo_doc')->nullable();
            $table->string('bmet_rl_no')->nullable();
            $table->string('regulatory_doc')->nullable();
            $table->string('status')->default('PENDING');
            $table->unsignedTinyInteger('trust_score')->default(0);
            $table->decimal('average_rating', 3, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('consultation_leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete();
            $table->string('client_type');
            $table->string('status')->default('NEW');
            $table->timestamps();
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('review_text');
            $table->string('proof_doc')->nullable();
            $table->string('status')->default('PENDING');
            $table->text('agency_reply')->nullable();
            $table->timestamps();
        });

        Schema::create('scam_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reporter_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete();
            $table->text('reason');
            $table->string('evidence_doc')->nullable();
            $table->string('status')->default('PENDING');
            $table->timestamps();
        });

        Schema::create('saved_agencies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete();
            $table->unique(['user_id', 'agency_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('saved_agencies');
        Schema::dropIfExists('scam_reports');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('consultation_leads');
        Schema::dropIfExists('agencies');
        Schema::dropIfExists('worker_profiles');
        Schema::dropIfExists('student_profiles');
    }
};
