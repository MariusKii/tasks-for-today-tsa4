<?php

namespace Tests\Feature;

use App\Models\Task;
use Database\Seeders\DeploymentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeploymentSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_redeploy_seeding_preserves_task_changes_and_archives(): void
    {
        $this->seed(DeploymentSeeder::class);
        $task = Task::where('status', 'pending')->firstOrFail();
        $task->status = 'done';
        $task->is_archived = true;
        $task->save();
        $this->seed(DeploymentSeeder::class);
        $this->assertDatabaseCount('tasks', 8);
        $this->assertDatabaseCount('public_profiles', 1);
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'status' => 'done', 'is_archived' => true]);
    }
}
