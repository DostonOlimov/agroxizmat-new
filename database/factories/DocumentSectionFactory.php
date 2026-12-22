<?php

namespace Database\Factories;

use App\Enums\DocumentGroup;
use App\Models\DocumentSection;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<DocumentSection> */
class DocumentSectionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'group' => DocumentGroup::Normative,
            'slug' => fake()->unique()->slug(2),
            'title' => ['uz-UZ' => fake()->sentence(3)],
        ];
    }
}
