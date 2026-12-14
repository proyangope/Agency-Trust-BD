<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('worker_profiles', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->id('worker_id');
            $table->foreignId('user_id')
                ->unique()
                ->constrained('users', 'user_id')
                ->cascadeOnDelete();

            $table->string('preferred_country', 100)->nullable()->index();
            $table->string('job_skill', 100)->nullable()->index();
            $table->string('experience', 40)->nullable(); // Fresher, 1-2 Years, 3+ Years
            $table->string('passport_status', 40)->nullable(); // Ready, Applied, No Passport

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('worker_profiles');
    }
};
