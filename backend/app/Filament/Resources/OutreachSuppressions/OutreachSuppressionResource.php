<?php

namespace App\Filament\Resources\OutreachSuppressions;

use App\Filament\Resources\OutreachSuppressions\Pages\CreateOutreachSuppression;
use App\Filament\Resources\OutreachSuppressions\Pages\ListOutreachSuppressions;
use App\Filament\Resources\OutreachSuppressions\Schemas\OutreachSuppressionForm;
use App\Filament\Resources\OutreachSuppressions\Tables\OutreachSuppressionsTable;
use App\Models\OutreachSuppression;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class OutreachSuppressionResource extends Resource
{
    protected static ?string $model = OutreachSuppression::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNoSymbol;

    protected static string|\UnitEnum|null $navigationGroup = 'Outreach';

    protected static ?string $navigationLabel = 'Suppressions';

    protected static ?string $modelLabel = 'Suppression';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return OutreachSuppressionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OutreachSuppressionsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOutreachSuppressions::route('/'),
            'create' => CreateOutreachSuppression::route('/create'),
        ];
    }
}
