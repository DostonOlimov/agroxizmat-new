<?php

namespace Database\Factories;

use App\Models\Video;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Video> */
class VideoFactory extends Factory
{
    public function definition(): array
    {
        return ['title' => ['uz-UZ' => fake()->sentence(3)], 'url' => 'https://youtu.be/GDs4qvf8RuI'];
    }
}
