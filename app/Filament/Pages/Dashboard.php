<?php

namespace App\Filament\Pages;

use Filament\Actions;
use Filament\Pages\Page;
use Filament\Actions\Action;
use Illuminate\Support\Facades\Auth;
use Filament\Pages\Dashboard as PagesDashboard;

class Dashboard extends PagesDashboard
{
    protected static ?int $navigationSort = -2;

    public static function shouldRegisterNavigation(): bool
    {
        // Hide this dashboard in navigation since we'll use role-specific dashboards
        return auth()->user()->isAdmin();
    }

    public function mount(): void
    {
        if (auth()->user()->isHost()) {     

            redirect()->route('filament.admin.pages.host-dashboard');

        }elseif(auth()->user()->isAttendee()){

            redirect()->route('filament.admin.pages.attendee-dashboard-view');

        }
    }

    public function getSubheading(): string
    {
        return "Welcome, " . auth()->user()->name;
    }

    public static function canAccess(): bool
    {
        if (Auth::user()->isHost()) {
            return true;
         }elseif (Auth::user()->isAdmin()) {
            return true;
         }else{
             return true;
         }
    }

    public function getHeaderActions(): array
    {
        return [
             Actions\Action::make('events')
                ->label('Visit Event Website')
                ->icon('heroicon-o-eye')
                ->url('/events')
                ->openUrlInNewTab(),

            Actions\Action::make('events')
                ->label('New Event')
                ->icon('heroicon-o-plus-circle')
                ->url('/admin/events/create')
                ->visible(fn () => auth()->user()->isAdmin() || auth()->user()->isHost())
        ];
    }    
}
