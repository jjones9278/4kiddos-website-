<?php

// app/Filament/Pages/HostPendingApproval.php
namespace App\Filament\Pages;

use Filament\Pages\Page;

class HostPendingApproval extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-clock';
    protected static ?string $navigationLabel = 'Application Status';
    protected static ?string $title = 'Host Application Status';
    protected static string $view = 'filament.pages.host-pending-approval';
    
    public static function shouldRegisterNavigation(): bool
    {
        return auth()->check() && 
               auth()->user()->isHost() && 
               auth()->user()->hostProfile && 
               auth()->user()->hostProfile->approval_status !== 'approved';
    }
    
    public function mount(): void
    {
        // Redirect if user is not a host or already approved
        if (!auth()->user()->isHost()) {
            redirect()->route('filament.admin.pages.dashboard');
        }
        
        if (auth()->user()->hostProfile && 
            auth()->user()->hostProfile->approval_status === 'approved') {
            redirect()->route('filament.admin.pages.host-dashboard');
        }
    }
    
    public function getViewData(): array
    {
        $hostProfile = auth()->user()->hostProfile;
        
        return [
            'status' => $hostProfile->approval_status,
            'rejectionReason' => $hostProfile->rejection_reason ?? null,
            'submittedAt' => $hostProfile->created_at,
        ];
    }
}
