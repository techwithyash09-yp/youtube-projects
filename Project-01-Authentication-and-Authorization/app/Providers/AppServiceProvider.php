<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Use our own pagination markup (resources/views/pagination/ui.blade.php).
        Paginator::defaultView('pagination.ui');

        /*
         * SUPER ADMIN BYPASS
         * ------------------
         * Laravel runs every "before" callback ahead of any permission check
         * (the `permission:` route middleware, @can in Blade, $user->can(...), ...).
         *
         *   return true  -> access granted, no further checks
         *   return null  -> "I have no opinion", normal permission checks continue
         *
         * So a Super Admin passes every check, everybody else is checked normally.
         * Never return `false` here, that would block people even if they have the permission.
         */
        Gate::before(function (User $user, string $ability) {
            return $user->isSuperAdmin() ? true : null;
        });
    }
}
