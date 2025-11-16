<?php

namespace App\Filament\Resources\HostProfileResource\Pages;

use App\Filament\Resources\HostProfileResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHostProfile extends EditRecord
{
    protected static string $resource = HostProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
