<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('public_profiles', function (Blueprint $table) {
            $table->json('members')->nullable();
        });

        // Replace only the inherited demo profile, preserving manually edited records.
        $profile = config('public_profile');
        DB::table('public_profiles')
            ->where('username', 'CHANGE_ME')
            ->where('email', 'change-me@example.invalid')
            ->update([
                'full_name' => $profile['full_name'],
                'username' => $profile['username'],
                'email' => $profile['email'],
                'members' => json_encode($profile['members'], JSON_THROW_ON_ERROR),
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        Schema::table('public_profiles', function (Blueprint $table) {
            $table->dropColumn('members');
        });
    }
};
