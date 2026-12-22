<?php

namespace Database\Factories;

use App\Enums\MessageType;
use App\Models\Message;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Message> */
class MessageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'type' => MessageType::Appeal,
            'name' => fake()->name(),
            'phone' => '+998 90 123 45 67',
            'subject' => fake()->sentence(3),
            'body' => fake()->paragraph(),
            'locale' => 'uz-UZ',
        ];
    }
}
