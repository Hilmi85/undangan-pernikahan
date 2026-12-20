<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Support\InvitationThemeRegistry;
use Illuminate\View\View;

class PublicInvitationController extends Controller
{
    public function show(string $slug, InvitationThemeRegistry $themes): View
    {
        $invitation = Invitation::query()
            ->with(['events', 'media'])
            ->where('slug', $slug)
            ->where('status', Invitation::STATUS_PUBLISHED)
            ->firstOrFail();

        return view('invitations.show', [
            'invitation' => $invitation,
            'preview' => false,
            'theme' => $themes->resolve($invitation->theme_key),
        ]);
    }
}
