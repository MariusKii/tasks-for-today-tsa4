<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // TSA3's users were public profile records, never authentication accounts.
        Schema::rename('users', 'public_profiles');
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
        Schema::table('tasks', function (Blueprint $table) {
            $table->boolean('is_archived')->default(false)->index();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
        });
        DB::table('tasks')->where('status', 'completed')->update(['status' => 'done']);
    }

    public function down(): void
    {
        DB::table('tasks')->where('status', 'done')->update(['status' => 'completed']);
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->dropIndex(['is_archived']);
            $table->dropColumn('is_archived');
        });
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
        Schema::rename('public_profiles', 'users');
    }
};
