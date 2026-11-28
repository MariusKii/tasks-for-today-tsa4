<?php

namespace Database\Factories;

use App\Models\PublicProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<PublicProfile> */
class PublicProfileFactory extends Factory
{
    public function definition(): array
    {
        return ['username' => fake()->unique()->userName(), 'full_name' => fake()->name(), 'email' => fake()->safeEmail()];
    }
}
