<?php

namespace App\Filament\Resources\SalesInquiryResource\Pages;

use App\Filament\Resources\SalesInquiryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSalesInquiry extends EditRecord
{
    protected static string $resource = SalesInquiryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
