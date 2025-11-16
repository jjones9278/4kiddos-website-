<?php

namespace App\Filament\Resources\OrganizerPayoutResource\Pages;

use Filament\Actions;
use Illuminate\Support\Facades\Auth;
use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\OrganizerPayoutResource;

class CreateOrganizerPayout extends CreateRecord
{
    protected static string $resource = OrganizerPayoutResource::class;

    // public function handleRecordCreation(array $data): \Illuminate\Database\Eloquent\Model
    // {
    //     dd($data);
    // }

    public function mutateFormDataBeforeCreate(array $data): array
    {
        $userId  = Auth::id();

        $data["user_id"] = $userId;

        return $data;

    }

}
