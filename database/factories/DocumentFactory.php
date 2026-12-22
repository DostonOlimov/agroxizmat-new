<?php

namespace Database\Factories;

use App\Models\Document;
use App\Models\DocumentSection;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Document> */
class DocumentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'document_section_id' => DocumentSection::factory(),
            'title' => ['uz-UZ' => fake()->sentence()],
            'url' => ['uz-UZ' => 'https://lex.uz/docs/1'],
        ];
    }
}
