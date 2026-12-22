<?php

namespace Database\Factories;

use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Page> */
class PageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'slug' => fake()->unique()->slug(),
            'title' => ['uz-UZ' => fake()->sentence()],
            'content' => ['uz-UZ' => '<p>'.fake()->paragraph().'</p>'],
            'is_published' => true,
            'published_at' => now()->subDay(),
        ];
    }
}
