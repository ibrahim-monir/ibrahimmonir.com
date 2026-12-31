<?php

namespace App\Filament\Resources\OutreachSuppressions\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class OutreachSuppressionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('email')->email()->required()->unique(ignoreRecord: true),
            Select::make('reason')
                ->options([
                    'manual' => 'Manual',
                    'unsubscribe' => 'Unsubscribe',
                    'bounce' => 'Bounce',
                    'complaint' => 'Complaint',
                ])
                ->default('manual')->required(),
        ]);
    }
}
