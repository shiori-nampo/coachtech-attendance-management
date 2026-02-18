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
use App\Http\Requests\LoginRequest as MyCustomLoginRequest;
use App\Http\Responses\LoginResponse;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(\Laravel\Fortify\Contracts\LoginResponse::class,function () {
            return new class implements \Laravel\Fortify\Contracts\LoginResponse {
                public function toResponse($request) {
                    return  auth()->user()->is_admin ? redirect()->intended('/admin/attendance/list') : redirect()->intended('/attendance');
                }
            };
        });

        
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
        $email = (string) $request->email;

        return Limit::perMinute(10)->by($email . $request->ip());
    });

    Fortify::authenticateUsing(function (Request $request) {


        if (Auth::attempt($request->only('email','password'))) {
            return Auth::user();
        }

        throw ValidationException::withMessages([
            'email' => 'ログイン情報が登録されていません',
        ]);
    });

    $this->app->singleton(LoginResponseContract::class, LoginResponse::class);
    }
}
