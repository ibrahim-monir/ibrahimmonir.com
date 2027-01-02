<?php

namespace App\Filament\Resources\BqPayments\Pages;

use App\Filament\Resources\BqPayments\BqPaymentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBqPayments extends ListRecords
{
    protected static string $resource = BqPaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
