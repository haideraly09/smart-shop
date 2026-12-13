<?php

namespace App\Providers;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\ServiceProvider;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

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


RateLimiter::for('ai', function (Request $request) {
    $by = $request->user()?->id ?: $request->ip();

    $tooMany = fn (Request $request, array $headers) => response()->json(
        ['message' => 'AI ki limit poori ho gayi, thori der baad try karein.'],
        429,
        $headers
    );

    return [
        Limit::perMinute(6)->by($by)->response($tooMany),
        Limit::perDay(60)->by($by)->response($tooMany),
    ];
});
    }
}
