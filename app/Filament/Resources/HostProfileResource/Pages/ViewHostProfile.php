<?php

namespace App\Filament\Resources\HostProfileResource\Pages;

use App\Filament\Resources\HostProfileResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewHostProfile extends ViewRecord
{
    protected static string $resource = HostProfileResource::class;
    
    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\Action::make('viewEvents')
                ->label('View Events')
                ->url(fn ($record) => route('filament.admin.resources.events.index', [
                    'tableFilters[organizer_id][value]' => $record->user_id,
                ])),
            Actions\Action::make('viewOrders')
                ->label('View Orders')
                ->url(function ($record) {
                    $eventIds = \App\Models\Event::where('organizer_id', $record->user_id)->pluck('id');
                    if ($eventIds->isEmpty()) {
                        return route('filament.admin.resources.orders.index');
                    }
                    
                    return route('filament.admin.resources.orders.index', [
                        'tableFilters[event_id][value]' => $eventIds->join(','),
                    ]);
                }),
            Actions\Action::make('viewTickets')
                ->label('View Tickets')
                ->url(function ($record) {
                    $eventIds = \App\Models\Event::where('organizer_id', $record->user_id)->pluck('id');
                    if ($eventIds->isEmpty()) {
                        return route('filament.admin.resources.tickets.index');
                    }
                    
                    return route('filament.admin.resources.tickets.index', [
                        'tableFilters[event_id][value]' => $eventIds->join(','),
                    ]);
                }),
        ];
    }
}
