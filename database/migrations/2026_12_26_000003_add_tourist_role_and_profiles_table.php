<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('STUDENT', 'WORKER', 'TOURIST', 'AGENCY', 'ADMIN') NOT NULL DEFAULT 'STUDENT'");
            DB::statement("ALTER TABLE consultation_leads MODIFY COLUMN client_type ENUM('STUDENT', 'WORKER', 'TOURIST') NOT NULL");
        } else {
            Schema::table('users', function (Blueprint $table): void {
                $table->string('role', 20)->default('STUDENT')->change();
            });

            Schema::table('consultation_leads', function (Blueprint $table): void {
                $table->string('client_type', 20)->change();
            });
        }

        if (! Schema::hasTable('tourist_profiles')) {
            Schema::create('tourist_profiles', function (Blueprint $table): void {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';

                $table->id('tourist_id');
                $table->foreignId('user_id')
                    ->unique()
                    ->constrained('users', 'user_id')
                    ->cascadeOnDelete();

                $table->string('preferred_country', 100)->nullable();
                $table->string('travel_month', 60)->nullable();
                $table->string('trip_purpose', 100)->nullable();
                $table->unsignedBigInteger('budget')->nullable();
                $table->string('passport_status', 40)->nullable();
                $table->text('additional_notes')->nullable();

                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tourist_profiles');

        $driver = DB::getDriverName();
        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE consultation_leads MODIFY COLUMN client_type ENUM('STUDENT', 'WORKER') NOT NULL");
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('STUDENT', 'WORKER', 'AGENCY', 'ADMIN') NOT NULL DEFAULT 'STUDENT'");
        }
    }
};
