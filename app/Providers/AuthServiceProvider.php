<?php

namespace App\Providers;

use CustomLogoutResponse;
use Illuminate\Support\ServiceProvider;
use App\Http\Responses\CustomLoginResponse;
// use App\Http\Responses\CustomLogoutResponse;
use Filament\Http\Responses\Auth\Contracts\LoginResponse;
use Filament\Http\Responses\Auth\Contracts\LogoutResponse;

class AuthServiceProvider extends ServiceProvider
{
    public function register()
    {
        // $this->app->singleton(LoginResponse::class, CustomLoginResponse::class);
        // $this->app->singleton(LogoutResponse::class, CustomLogoutResponse::class);
    }

    public function boot()
    {
        //
    }
}