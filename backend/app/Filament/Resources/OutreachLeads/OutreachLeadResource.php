<?php

namespace App\Filament\Resources\OutreachLeads;

use App\Filament\Resources\OutreachLeads\Pages\CreateOutreachLead;
use App\Filament\Resources\OutreachLeads\Pages\EditOutreachLead;
use App\Filament\Resources\OutreachLeads\Pages\ListOutreachLeads;
use App\Filament\Resources\OutreachLeads\Schemas\OutreachLeadForm;
use App\Filament\Resources\OutreachLeads\Tables\OutreachLeadsTable;
use App\Models\OutreachLead;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class OutreachLeadResource extends Resource
{
    protected static ?string $model = OutreachLead::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static string|\UnitEnum|null $navigationGroup = 'Outreach';

    protected static ?string $navigationLabel = 'Leads';

    protected static ?string $modelLabel = 'Outreach Lead';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return OutreachLeadForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OutreachLeadsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOutreachLeads::route('/'),
            'create' => CreateOutreachLead::route('/create'),
            'edit' => EditOutreachLead::route('/{record}/edit'),
        ];
    }
}
