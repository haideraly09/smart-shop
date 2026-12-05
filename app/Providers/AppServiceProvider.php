<?php

namespace App\Providers;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\ServiceProvider;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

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
        //
        Model::preventLazyLoading(! app()->isProduction());
        Gate::define('admin', fn (User $user) => $user->role === 'admin');
Gate::define('manage-products', fn (User $user) => $user->role === 'admin');
Gate::define('view-reports', fn (User $user) => $user->role === 'admin');
Gate::define('make-sales', fn (User $user) => in_array($user->role, ['admin', 'staff']));
    }
}
