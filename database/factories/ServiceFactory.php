<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Service> */
class ServiceFactory extends Factory
{
    public function definition(): array
    {
        return ['slug' => fake()->unique()->slug(3), 'title' => ['uz-UZ' => fake()->sentence(3)]];
    }
}
