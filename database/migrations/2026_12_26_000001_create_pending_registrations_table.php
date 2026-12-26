<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pending_registrations')) {
            Schema::create('pending_registrations', function (Blueprint $table): void {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';

                $table->id();
                $table->string('token', 64)->unique();
                $table->string('email')->index();
                $table->string('phone', 25)->nullable()->index();
                $table->longText('payload');
                $table->string('otp_hash');
                $table->timestamp('expires_at');
                $table->unsignedTinyInteger('attempts')->default(0);
                $table->timestamp('sent_at');
                $table->timestamps();
            });
        }

        // Clean up only any leftover unverified test record for sourav0810@gmail.com; never touch verified accounts.
        DB::table('users')
            ->where('email', 'sourav0810@gmail.com')
            ->whereNull('email_verified_at')
            ->delete();
    }

    public function down(): void
    {
        Schema::dropIfExists('pending_registrations');
    }
};
