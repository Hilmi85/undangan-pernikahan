<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalInvitations' => Invitation::query()->count(),
            'publishedInvitations' => Invitation::query()->where('status', Invitation::STATUS_PUBLISHED)->count(),
            'draftInvitations' => Invitation::query()->where('status', Invitation::STATUS_DRAFT)->count(),
            'recentInvitations' => Invitation::query()
                ->withCount('events')
                ->latest('updated_at')
                ->limit(5)
                ->get(),
        ]);
    }
}
