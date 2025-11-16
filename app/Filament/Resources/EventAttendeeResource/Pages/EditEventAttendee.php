<?php

namespace App\Filament\Resources\EventAttendeeResource\Pages;

use App\Filament\Resources\EventAttendeeResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Support\Facades\Storage;

class EditEventAttendee extends EditRecord
{
    protected static string $resource = EventAttendeeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
            
            // Generate QR Code - Updated to use BaconQrCode with SVG backend
            Actions\Action::make('generateQrCode')
                ->label('Generate QR')
                ->icon('heroicon-o-qr-code')
                ->action(function () {
                    $record = $this->record;
                    
                    // Generate unique check-in code
                    $checkInCode = "attendee-{$record->id}-{$record->event_id}-" . md5($record->user_id . time());
                    
                    // Generate QR code using BaconQrCode with SVG backend (no Imagick required)
                    $renderer = new ImageRenderer(
                        new RendererStyle(200),
                        new SvgImageBackEnd()
                    );
                    $writer = new Writer($renderer);
                    $qrCode = $writer->writeString(route('attendee.check-in', ['code' => $checkInCode]));
                        
                    $path = "qrcodes/attendee-{$record->id}.svg";
                    Storage::disk('public')->put($path, $qrCode);
                    
                    // Update record with check-in code reference
                    $record->update(['check_in_code' => $checkInCode]);
                    
                    // Notify attendee
                    Notification::make()
                        ->title('QR Code Ready')
                        ->body("Your check-in QR code for {$record->event->title} is now available.")
                        ->actions([
                            \Filament\Notifications\Actions\Action::make('download')
                                ->label('Download QR Code')
                                ->url(Storage::disk('public')->url($path))
                                ->openUrlInNewTab(),
                        ])
                        ->sendToDatabase($record->user);
                }),
        ];
    }
    
    protected function afterSave(): void
    {
        $attendee = $this->record;
        
        // If status was changed, send notification
        if ($attendee->wasChanged('status')) {
            $statusMessages = [
                'registered' => 'Your registration is being processed.',
                'confirmed' => 'Your registration has been confirmed.',
                'checked_in' => 'You have been checked in to the event.',
                'cancelled' => 'Your registration has been cancelled.',
                'no_show' => 'You were marked as no-show for this event.',
            ];
            
            $message = $statusMessages[$attendee->status] ?? 'Your registration status has been updated.';
            
            Notification::make()
                ->title('Status Updated')
                ->body($message)
                ->icon(match($attendee->status) {
                    'confirmed' => 'heroicon-o-check-circle',
                    'checked_in' => 'heroicon-o-ticket',
                    'cancelled' => 'heroicon-o-x-circle',
                    'no_show' => 'heroicon-o-eye-slash',
                    default => 'heroicon-o-information-circle',
                })
                ->sendToDatabase($attendee->user);
        }
    }
}