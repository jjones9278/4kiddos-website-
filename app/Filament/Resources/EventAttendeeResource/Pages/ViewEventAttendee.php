<?php

namespace App\Filament\Resources\EventAttendeeResource\Pages;

use App\Filament\Resources\EventAttendeeResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Facades\Storage;

class ViewEventAttendee extends ViewRecord
{
    protected static string $resource = EventAttendeeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            
            // View QR Code if exists (updated to .svg extension)
            // Actions\Action::make('viewQrCode')
            //     ->label('View QR Code')
            //     ->icon('heroicon-o-qr-code')
            //     ->url(fn ($record) => $record->check_in_code ? 
            //         Storage::disk('public')->url("qrcodes/attendee-{$record->id}.svg") : null)
            //     ->openUrlInNewTab()
            //     ->visible(fn ($record) => !empty($record->check_in_code)),
                
            // Check In Action
            // Actions\Action::make('checkIn')
            //     ->label('Check In')
            //     ->icon('heroicon-o-ticket')
            //     ->requiresConfirmation()
            //     ->action(function () {
            //         $record = $this->record;
                    
            //         $record->update([
            //             'status' => 'checked_in',
            //             'check_in_time' => now(),
            //         ]);
                    
            //         // Send notification to attendee
            //         Notification::make()
            //             ->title('Checked In Successfully')
            //             ->body("You have been checked in to {$record->event->title}.")
            //             ->success()
            //             ->sendToDatabase($record->user);
            //     })
            //     ->visible(fn () => in_array($this->record->status, ['registered', 'confirmed']) 
            //         && !$this->record->check_in_time),
        ];
    }
}