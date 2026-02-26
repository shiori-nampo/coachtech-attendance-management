<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Fortify;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Http\Requests\LoginRequest as FortifyLoginRequest;
use App\Http\Requests\LoginRequest as CustomLoginRequest;
use App\Http\Responses\LoginResponse;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Illuminate\Foundation\Http\FormRequest;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(FortifyLoginRequest::class, CustomLoginRequest::class);

        $this->app->singleton(LoginResponseContract::class, LoginResponse::class);

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Fortify::createUsersUsing(CreateNewUser::class);

        Fortify::registerView(function() {
            return view('auth.register');
        });

        Fortify::loginView(function () {
            return view('auth.login');
    });

    RateLimiter::for('login', function (Request $request) {
        return Limit::perMinute(10)->by($request->email . $request->ip());
    });

    Fortify::authenticateUsing(function (CustomLoginRequest $request) {
        $user = \App\Models\User::where('email', $request->email)->first();

        if (!$user || !\Illuminate\Support\Facades\Hash::check($request->password, $user->password)) {
            return null;
        }

        $isAdminForm = str_starts_with($request->path(), 'admin');

        if ($isAdminForm && !$user->is_admin) {
            return null;
        }

        if (!$isAdminForm && $user->is_admin) {
            return null;
        }

        return $user;
    });

    }
}
