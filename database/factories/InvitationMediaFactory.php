<?php

namespace Database\Factories;

use App\Models\Invitation;
use App\Models\InvitationMedia;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<InvitationMedia>
 */
class InvitationMediaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'invitation_id' => Invitation::factory(),
            'path' => 'pending/'.Str::uuid().'-1600.webp',
            'responsive_variants' => [],
            'alt_text' => fake()->sentence(5),
            'width' => 1600,
            'height' => 1200,
            'file_size' => 180000,
            'mime_type' => 'image/webp',
            'sort_order' => 1,
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (InvitationMedia $media): void {
            $prefix = 'invitations/'.$media->invitation_id.'/media/';

            if (! str_starts_with($media->path, $prefix)) {
                $media->path = $prefix.Str::uuid().'-'.$media->width.'.webp';
            }
        });
    }
}
