<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MigrationUpgradeTest extends TestCase
{
    use RefreshDatabase;

    public function test_tsa3_records_survive_authentication_upgrade(): void
    {
        $migration = require database_path('migrations/2026_11_28_000001_add_authentication_and_archiving.php');
        $migration->down();
        DB::table('users')->insert(['username' => 'legacy_student', 'full_name' => 'Legacy Student', 'email' => 'legacy@example.test']);
        DB::table('tasks')->insert(['title' => 'Existing completed work', 'status' => 'completed', 'task_date' => '2026-11-12']);
        $migration->up();
        $this->assertDatabaseHas('public_profiles', ['username' => 'legacy_student', 'full_name' => 'Legacy Student']);
        $this->assertDatabaseHas('tasks', ['title' => 'Existing completed work', 'status' => 'done', 'is_archived' => false, 'user_id' => null]);
        $this->assertDatabaseCount('users', 0);
    }
}
