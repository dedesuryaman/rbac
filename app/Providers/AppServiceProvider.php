<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Carbon;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            $user = auth()->user();
            if (!$user) return;

            // Get unread notifications
            $notifications = $user->unreadNotifications->sortByDesc('created_at');

            // Group notifications by type or custom category
            $grouped = $notifications->groupBy(function ($item) {
                // Example: group by 'type' (or you can use $item->data['category'])
                return $item->type;
            });

            // Count per group
            $groupSummary = [];
            foreach ($grouped as $type => $items) {
                $groupSummary[] = [
                    'icon' => match($type) {
                        'App\Notifications\MessageNotification' => 'fas fa-envelope',
                        'App\Notifications\FriendRequestNotification' => 'fas fa-users',
                        'App\Notifications\ReportNotification' => 'fas fa-file',
                        default => 'fas fa-bell',
                    },
                    'count' => $items->count(),
                    'label' => match($type) {
                        'App\Notifications\MessageNotification' => $items->count() . ' new messages',
                        'App\Notifications\FriendRequestNotification' => $items->count() . ' friend requests',
                        'App\Notifications\ReportNotification' => $items->count() . ' new reports',
                        default => $items->count() . ' notifications',
                    },
                    'latest' => $items->first()->created_at->diffForHumans(),
                    'url' => '#', // Optional: add per notification type URL
                ];
            }

            $view->with(compact('groupSummary', 'notifications'));
        });
    }
}
