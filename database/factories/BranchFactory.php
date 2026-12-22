<?php

namespace Database\Factories;

use App\Enums\Region;
use App\Models\Branch;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Branch> */
class BranchFactory extends Factory
{
    public function definition(): array
    {
        return [
            'region' => fake()->unique()->randomElement(Region::cases()),
            'slug' => fake()->unique()->slug(2),
            'name' => ['uz-UZ' => fake()->city()],
        ];
    }
}
