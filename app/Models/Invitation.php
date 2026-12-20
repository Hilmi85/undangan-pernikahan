<?php

namespace App\Models;

use Database\Factories\InvitationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'client_name',
    'slug',
    'bride_name',
    'groom_name',
    'bride_father_name',
    'bride_mother_name',
    'groom_father_name',
    'groom_mother_name',
    'welcome_message',
    'wedding_date',
    'theme_key',
    'sections',
    'closing_message',
    'thank_you_message',
    'seo_title',
    'seo_description',
    'status',
    'published_at',
])]
class Invitation extends Model
{
    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    public const STARTER_THEME = 'starter';

    public const ALLOWED_SECTIONS = ['story', 'events', 'gallery'];

    /** @use HasFactory<InvitationFactory> */
    use HasFactory;

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'wedding_date' => 'date',
            'sections' => 'array',
            'published_at' => 'immutable_datetime',
        ];
    }

    /** @return HasMany<WeddingEvent, $this> */
    public function events(): HasMany
    {
        return $this->hasMany(WeddingEvent::class)->orderBy('sort_order');
    }

    /** @return HasMany<InvitationMedia, $this> */
    public function media(): HasMany
    {
        return $this->hasMany(InvitationMedia::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }
}
