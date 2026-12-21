<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['theme_key', 'theme_type', 'price'])]
class InvitationThemePrice extends Model
{
    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'price' => 'integer',
        ];
    }
}
