<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;

class QrScanner extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.qr-scanner';
    // protected static bool $shouldRegisterNavigation = false;

    // public static function shouldRegisterNavigation(): bool
    // {
    //     return auth()->check() && (auth()->user()->isHost() || auth()->user()->isAdmin());
    // }

    public static function canAccess(): bool
    {
        if (Auth::user()->isHost()) {
            return true;
         }elseif (Auth::user()->isAdmin()) {
            return true;
         }else{
             return false;
         }
    }

    public static function shouldRegisterNavigation(): bool
    {
        $user = auth()->user();
        if (!$user || !$user->hostProfile || $user->hostProfile->approval_status !== 'approved') {
            return false;
        }else {
            return true;
        }
    }
}
