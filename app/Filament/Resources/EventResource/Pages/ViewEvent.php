<?php

namespace App\Filament\Resources\EventResource\Pages;

use App\Filament\Resources\EventResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\Group;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\Actions;
use Filament\Infolists\Components\Actions\Action;
use Filament\Infolists\Components\Fieldset;
use Filament\Support\Enums\FontWeight;
use Illuminate\Support\HtmlString;

class ViewEvent extends ViewRecord
{
    protected static string $resource = EventResource::class;

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Grid::make(2)
                    ->schema([
                        Section::make('Banner')
                            ->schema([
                                ImageEntry::make('image')
                                    ->disk('public')
                                    ->height('')
                                    ->extraImgAttributes(['class' => 'rounded-xl object-cover w-full']),
                            ])
                            ->columnSpan(1),
                            
                        Section::make('Description')
                            ->schema([
                                TextEntry::make('title')
                                        ->weight(FontWeight::Bold)
                                        ->size('text-2xl'),
                                Group::make([
                                    TextEntry::make('category.name')
                                        ->badge()
                                        ->color('primary'),
                                        
                                    TextEntry::make('status')
                                        ->badge()
                                        ->color(fn (string $state): string => match ($state) {
                                            'published' => 'success',
                                            'draft' => 'warning',
                                            'cancelled' => 'danger',
                                            default => 'gray',
                                        }),
                                        
                                    TextEntry::make('event_mode')
                                        ->badge()
                                        ->color(fn (string $state): string => match ($state) {
                                            'offline' => 'info',
                                            'online' => 'success',
                                            'hybrid' => 'warning',
                                            default => 'gray',
                                        }),
                                ])->columns(['lg' => 3, 'md' => 3, 'sm' => 3]),
                                
                                Group::make([
                                    TextEntry::make('description')
                                        ->markdown()
                                        ->columnSpanFull(),
                                ])->columns(1),
                                
                            ])
                            ->columnSpan(1),
                    ])->columnSpanFull(),
                    
                Fieldset::make('Event Details')
                    // ->columns(2)
                    ->columns(['lg' => 3, 'md' => 3, 'sm' => 2])
                    ->schema([
                       
                            TextEntry::make('start_date')
                                ->label('Start Date & Time')
                                ->dateTime()
                                ->icon('heroicon-o-calendar'),
                            
                            TextEntry::make('end_date')
                                ->label('End Date & Time')
                                ->dateTime()
                                ->icon('heroicon-o-calendar'),
                                TextEntry::make('venue')
                                ->icon('heroicon-o-map-pin'),
                                
                            TextEntry::make('max_attendees')
                                ->label('Capacity')
                                ->icon('heroicon-o-user-group'),
                        
                        
                       
                    ]),
                    
                Fieldset::make('Organizer Information')
                    ->schema([
                        TextEntry::make('organizer.name')
                            ->label('Organizer')
                            ->icon('heroicon-o-user'),
                            
                        TextEntry::make('organizer.email')
                            ->icon('heroicon-o-envelope'),
                    ])
                   ->columns(['lg' => 2, 'md' => 3, 'sm' => 2]),
                    
                Fieldset::make('Tickets & Registration')
                    ->schema([
                        TextEntry::make('tickets_count')
                            ->label('Available Ticket Types')
                            ->state(function ($record): int {
                                return $record->tickets()->count();
                            })
                            ->badge(),
                            
                        TextEntry::make('attendees_count')
                            ->label('Registered Attendees')
                            ->state(function ($record): int {
                                return $record->attendees()->count();
                            })
                            ->badge()
                            ->color('success'),
                            
                        TextEntry::make('available_seats')
                            ->label('Available Seats')
                            ->state(function ($record): string {
                                $registered = $record->attendees()->count();
                                $max = $record->max_attendees;
                                
                                if ($max === null) {
                                    return 'Unlimited';
                                }
                                
                                return ($max - $registered) . ' of ' . $max;
                            })
                            ->badge()
                            ->color(function ($state): string {
                                if ($state === 'Unlimited') {
                                    return 'info';
                                }
                                
                                [$available, $total] = explode(' of ', $state);
                                $ratio = (int) $available / (int) $total;
                                
                                if ($ratio <= 0.1) {
                                    return 'danger';
                                }
                                
                                if ($ratio <= 0.5) {
                                    return 'warning';
                                }
                                
                                return 'success';
                            }),
                    ])
                    ->columns(['lg' => 3, 'md' => 3, 'sm' => 2]),
                    
                Actions::make([
                    Action::make('edit')
                        ->url(fn ($record): string => route('filament.admin.resources.events.edit', $record))
                        ->icon('heroicon-o-pencil')
                        ->color('primary'),
                        
                    Action::make('view_attendees')
                        ->url(fn ($record): string => route('filament.admin.resources.event-attendees.index', $record))
                        ->icon('heroicon-o-user-group')
                        ->color('success'),
                        
                    Action::make('manage_tickets')
                        ->url(fn ($record): string => route('filament.admin.resources.tickets.index', $record))
                        ->icon('heroicon-o-ticket')
                        ->color('warning'),
                        
                    Action::make('publish')
                        ->visible(fn ($record): bool => $record->status === 'draft')
                        ->icon('heroicon-o-globe-alt')
                        ->color('success')
                        ->action(fn ($record) => $record->update(['status' => 'published'])),
                        
                    Action::make('cancel')
                        ->visible(fn ($record): bool => $record->status !== 'cancelled')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(fn ($record) => $record->update(['status' => 'cancelled'])),
                ])
            ]);
    }
}