<?php

namespace App\Filament\Resources\OutreachMessages;

use App\Filament\Resources\OutreachMessages\Pages\ListOutreachMessages;
use App\Filament\Resources\OutreachMessages\Tables\OutreachMessagesTable;
use App\Models\OutreachMessage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class OutreachMessageResource extends Resource
{
    protected static ?string $model = OutreachMessage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInbox;

    protected static string|\UnitEnum|null $navigationGroup = 'Outreach';

    protected static ?string $navigationLabel = 'Sent Log';

    protected static ?string $modelLabel = 'Outreach Message';

    protected static ?int $navigationSort = 3;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return OutreachMessagesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOutreachMessages::route('/'),
        ];
    }
}
