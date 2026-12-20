<?php

namespace Database\Factories;

use App\Models\Invitation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Invitation>
 */
class InvitationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'client_name' => fake()->company(),
            'slug' => fake()->unique()->slug(2),
            'bride_name' => fake()->firstNameFemale(),
            'groom_name' => fake()->firstNameMale(),
            'theme_key' => Invitation::STARTER_THEME,
            'sections' => Invitation::ALLOWED_SECTIONS,
            'status' => Invitation::STATUS_DRAFT,
        ];
    }
}
