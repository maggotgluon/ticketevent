<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::define('access-admin', function (User $user) {
            return (int)$user->is_admin === 1;
        });

        Gate::define('scan-tickets', function (User $user) {
            return (bool) $user->is_admin || $user->role === 'scanner';
        });

        Gate::define('manage-event', function (User $user, Event $event) {
            if ((bool) $user->is_admin) return true;
            return $user->role === 'event-admin' && $user->managed_event_id == $event->id;
        });
    }
}
