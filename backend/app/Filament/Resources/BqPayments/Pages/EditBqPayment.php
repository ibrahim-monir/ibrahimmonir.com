<?php

namespace App\Filament\Resources\BqPayments\Pages;

use App\Filament\Resources\BqPayments\BqPaymentResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBqPayment extends EditRecord
{
    protected static string $resource = BqPaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
