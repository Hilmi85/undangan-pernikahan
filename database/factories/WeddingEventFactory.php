<?php

namespace Database\Factories;

use App\Models\Invitation;
use App\Models\WeddingEvent;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WeddingEvent>
 */
class WeddingEventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $eventType = fake()->randomElement(['akad', 'resepsi']);

        return [
            'invitation_id' => Invitation::factory(),
            'event_type' => $eventType,
            'title' => $eventType === 'akad' ? 'Akad Nikah' : 'Resepsi',
            'starts_at' => fake()->dateTimeBetween('+1 month', '+1 year'),
            'venue_name' => fake()->company(),
            'address' => fake()->address(),
            'sort_order' => $eventType === 'akad' ? 0 : 1,
        ];
    }
}
