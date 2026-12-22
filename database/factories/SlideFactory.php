<?php

namespace Database\Factories;

use App\Models\Slide;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Slide> */
class SlideFactory extends Factory
{
    public function definition(): array
    {
        return ['title' => ['uz-UZ' => fake()->sentence(3)]];
    }
}
