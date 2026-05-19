<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use SocialiteProviders\Manager\SocialiteWasCalled;
use App\Models\User;
use App\Models\Event as EventModel;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        \Illuminate\Support\Facades\Gate::define('access-admin', function (User $user) {
            return (int)$user->is_admin === 1;
        });

        \Illuminate\Support\Facades\Gate::define('scan-tickets', function (User $user) {
            return (bool) $user->is_admin || $user->role === 'scanner';
        });

        \Illuminate\Support\Facades\Gate::define('manage-event', function (User $user, EventModel $event) {
            if ((bool) $user->is_admin) return true;
            return $user->role === 'event-admin' && $user->managed_event_id == $event->id;
        });
        
        Event::listen(function (SocialiteWasCalled $event) {
            $event->extendSocialite('line', \SocialiteProviders\Line\Provider::class);
        });
    }
}
