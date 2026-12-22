<?php

namespace Database\Factories;

use App\Models\Album;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Album> */
class AlbumFactory extends Factory
{
    public function definition(): array
    {
        return ['title' => ['uz-UZ' => fake()->sentence(3)]];
    }
}
