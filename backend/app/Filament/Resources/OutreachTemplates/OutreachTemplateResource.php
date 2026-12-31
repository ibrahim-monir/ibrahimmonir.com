<?php

namespace App\Filament\Resources\OutreachTemplates;

use App\Filament\Resources\OutreachTemplates\Pages\CreateOutreachTemplate;
use App\Filament\Resources\OutreachTemplates\Pages\EditOutreachTemplate;
use App\Filament\Resources\OutreachTemplates\Pages\ListOutreachTemplates;
use App\Filament\Resources\OutreachTemplates\Schemas\OutreachTemplateForm;
use App\Filament\Resources\OutreachTemplates\Tables\OutreachTemplatesTable;
use App\Models\OutreachTemplate;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class OutreachTemplateResource extends Resource
{
    protected static ?string $model = OutreachTemplate::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static string|\UnitEnum|null $navigationGroup = 'Outreach';

    protected static ?string $navigationLabel = 'Templates';

    protected static ?string $modelLabel = 'Outreach Template';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return OutreachTemplateForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OutreachTemplatesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOutreachTemplates::route('/'),
            'create' => CreateOutreachTemplate::route('/create'),
            'edit' => EditOutreachTemplate::route('/{record}/edit'),
        ];
    }
}
