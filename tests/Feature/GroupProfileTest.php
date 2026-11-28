<?php

namespace Tests\Feature;

use App\Models\PublicProfile;
use App\Models\Task;
use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GroupProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_profile_shows_group_details_and_assigned_responsibilities(): void
    {
        $this->seed(UserSeeder::class);
        $this->get('/profile')->assertOk()
            ->assertSee('GROUP 2 - DW31')->assertSee('Technoraws')->assertSee('N/A')
            ->assertSee('Marius De Asis')->assertSee('UI/UX & Backend')
            ->assertSee('Sebastian Miguel Galan')->assertSee('Database & Task CRUD')
            ->assertSee('Anakatrina Mangat')->assertSee('Authentication & Email Notifications')
            ->assertSee('Lamuel Reyes')->assertSee('Testing, Documentation & Deployment')
            ->assertDontSee('CHANGE_ME')->assertDontSee('change-me@example.invalid');
    }

    public function test_upgrade_updates_only_placeholder_and_preserves_accounts_and_tasks(): void
    {
        $migration = require database_path('migrations/2026_11_28_000002_finalize_group_public_profile.php');
        $migration->down();
        $placeholder = PublicProfile::create(['username' => 'CHANGE_ME', 'full_name' => 'Old profile', 'email' => 'change-me@example.invalid']);
        $custom = PublicProfile::factory()->create(['username' => 'edited-profile']);
        $account = User::factory()->create();
        $task = Task::factory()->create();
        $migration->up();
        $this->assertSame('GROUP 2 - DW31', $placeholder->fresh()->full_name);
        $this->assertCount(4, $placeholder->fresh()->members);
        $this->assertSame('edited-profile', $custom->fresh()->username);
        $this->assertNotNull($account->fresh());
        $this->assertNotNull($task->fresh());
    }

    public function test_member_names_and_roles_are_escaped(): void
    {
        PublicProfile::factory()->create(['members' => [['name' => '<script>name</script>', 'role' => '<script>role</script>']]]);
        $this->get('/profile')->assertOk()
            ->assertSee('&lt;script&gt;name&lt;/script&gt;', false)
            ->assertSee('&lt;script&gt;role&lt;/script&gt;', false)
            ->assertDontSee('<script>name</script>', false);
    }
}
