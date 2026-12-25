<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_profiles', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->id('profile_id');
            $table->foreignId('user_id')
                ->unique()
                ->constrained('users', 'user_id')
                ->cascadeOnDelete();

            // 1. Destination Preferences
            $table->string('target_country', 100)->nullable()->index();
            $table->string('expected_intake', 60)->nullable();
            $table->unsignedBigInteger('budget')->nullable();
            $table->string('intended_major', 120)->nullable();
            $table->string('funding_interest', 60)->nullable(); // Self-Funded, Looking for Scholarship

            // 2. Academic Background
            $table->string('latest_degree', 60)->nullable(); // HSC, Bachelor's, Master's
            $table->string('institution_name', 180)->nullable();
            $table->decimal('ssc_gpa', 4, 2)->nullable();
            $table->decimal('hsc_gpa', 4, 2)->nullable();
            $table->decimal('cgpa', 4, 2)->nullable();
            $table->unsignedSmallInteger('graduation_year')->nullable();

            // 3. English Proficiency
            $table->string('english_test_type', 30)->nullable(); // IELTS, PTE, TOEFL, None
            $table->decimal('ielts_score', 4, 1)->nullable();
            $table->string('moi_status', 60)->nullable(); // Have MOI, Planning to Take, Not Applicable

            // 4. General Details
            $table->string('study_gap', 40)->nullable(); // No Gap, 1 Year, 2 Years, 3+ Years
            $table->string('current_occupation', 40)->nullable(); // Student, Employed, Unemployed
            $table->string('passport_status', 40)->nullable(); // Have Passport, Applied, No Passport
            $table->string('current_city', 150)->nullable();
            $table->text('additional_notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_profiles');
    }
};
