<?php

namespace App\Models;

use Database\Factories\InvitationMediaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'path',
    'responsive_variants',
    'alt_text',
    'width',
    'height',
    'file_size',
    'mime_type',
    'sort_order',
])]
class InvitationMedia extends Model
{
    /** @use HasFactory<InvitationMediaFactory> */
    use HasFactory;

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'responsive_variants' => 'array',
            'width' => 'integer',
            'height' => 'integer',
            'file_size' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    /** @return BelongsTo<Invitation, $this> */
    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }

    /** @return list<string> */
    public function storagePaths(): array
    {
        $paths = [
            $this->path,
            ...array_column($this->responsive_variants ?? [], 'path'),
        ];

        return array_values(array_unique(array_filter(
            $paths,
            static fn (mixed $path): bool => is_string($path) && $path !== '',
        )));
    }
}
