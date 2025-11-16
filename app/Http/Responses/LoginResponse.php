<?php

namespace App\Http\Responses;

use Illuminate\Http\RedirectResponse;
use Livewire\Features\SupportRedirects\Redirector;

class LoginResponse extends \Filament\Http\Responses\Auth\LoginResponse
{
    public function toResponse($request): RedirectResponse|Redirector
    {   

        if(auth()->user()->isHost()) 
        {
            return redirect()->route("filament.admin.pages.host-dashboard");
        }
        
        if (auth()->user()->isAdmin()) 
        {
            return redirect()->route("filament.admin.pages.dashboard");
        }

        return parent::toResponse($request);
    }
}