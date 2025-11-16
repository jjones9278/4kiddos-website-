<?php

// app/Http/Middleware/EnsureHostRole.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Filament\Facades\Filament;

class EnsureHostRole
{
    public function handle(Request $request, Closure $next)
    {
        if (! auth()->check() || auth()->user()->function !== 'host') {

            // if (Filament::getCurrentPanel()->getId() === 'admin') {
            //     return redirect()->to( Filament::hasLogin() ? Filament::getLoginUrl() : Filament::getUrl());
            // }
            return redirect()->route(' filament.admin.auth.login');
        }

        // Check if host is approved
        if (auth()->user()->hostProfile->approval_status !== 'approved') {
            return redirect()->route('filament.admin.pages.host-pending-approval');
        }

        return $next($request);
    }
}