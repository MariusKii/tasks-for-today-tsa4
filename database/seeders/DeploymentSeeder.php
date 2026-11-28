<?php

namespace Database\Seeders;

use App\Models\PublicProfile;
use App\Models\Task;
use Illuminate\Database\Seeder;

class DeploymentSeeder extends Seeder
{
    public function run(): void
    {
        // Populate an empty deployment without resetting work on later releases.
        if (! Task::exists()) {
            $this->call(TaskSeeder::class);
        }
        if (! PublicProfile::exists()) {
            $this->call(UserSeeder::class);
        }
    }
}
