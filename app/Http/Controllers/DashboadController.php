<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
public function navbarNotifications()
{
    $user = auth()->user();

    $notifications = $user->unreadNotifications->sortByDesc('created_at');

    // Group notifications by time label
    $grouped = $notifications->groupBy(function($item) {
        $now = Carbon::now();
        $diffInMinutes = $now->diffInMinutes($item->created_at);
        $diffInHours = $now->diffInHours($item->created_at);
        $diffInDays = $now->diffInDays($item->created_at);

        if($diffInMinutes < 60) return 'Minutes ago';
        if($diffInHours < 24) return 'Hours ago';
        if($diffInDays == 1) return 'Yesterday';
        if($diffInDays < 7) return 'Days ago';
        return 'Older';
    });

    return view('layouts.partials.navbar', compact('grouped', 'notifications'));
}
}