<?php

namespace App\Filament\Resources\OutreachLeads;

use App\Filament\Resources\OutreachLeads\Pages\CreateOutreachLead;
use App\Filament\Resources\OutreachLeads\Pages\EditOutreachLead;
use App\Filament\Resources\OutreachLeads\Pages\ListOutreachLeads;
use App\Filament\Resources\OutreachLeads\Pages\ViewOutreachLead;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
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

    public static function infolist(Schema $schema): Schema
    {
        $badge = fn (string $f, array $colors) => TextEntry::make($f)->badge()
            ->color(fn (?string $state) => $colors[$state] ?? 'gray')->placeholder('—');

        return $schema->columns(1)->components([
            Grid::make(2)->schema([
                Section::make('🏫 Business')->schema([
                    TextEntry::make('business_name')->label('Business name')->weight('bold')->size('lg'),
                    TextEntry::make('niche')->label('Category / Niche')->placeholder('—'),
                    TextEntry::make('city')->label('District / City')->placeholder('—'),
                    TextEntry::make('country')->placeholder('—'),
                    TextEntry::make('website')->url(fn ($record) => $record->website)
                        ->openUrlInNewTab()->placeholder('—')->copyable(),
                    $badge('website_status', ['none' => 'danger', 'outdated' => 'warning', 'slow' => 'warning', 'no_ecommerce' => 'warning', 'ok' => 'success'])
                        ->label('Website status'),
                ]),
                Section::make('📇 Contact & Pipeline')->schema([
                    TextEntry::make('email')->copyable()->icon('heroicon-o-envelope'),
                    TextEntry::make('email_source_url')->label('Email source')
                        ->url(fn ($record) => $record->email_source_url)->openUrlInNewTab()
                        ->limit(60)->placeholder('—'),
                    TextEntry::make('phone_whatsapp')->label('Phone / WhatsApp')->copyable()->placeholder('—'),
                    TextEntry::make('social_url')->label('Facebook / Social')
                        ->url(fn ($record) => $record->social_url)->openUrlInNewTab()
                        ->limit(60)->placeholder('—'),
                    TextEntry::make('suggested_service')->label('Suggested service')->badge()->placeholder('—'),
                    $badge('priority', ['high' => 'danger', 'medium' => 'warning', 'low' => 'gray']),
                    $badge('status', ['new' => 'gray', 'contacted' => 'info', 'replied' => 'warning', 'meeting' => 'warning', 'proposal_sent' => 'warning', 'won' => 'success', 'lost' => 'danger', 'unsubscribed' => 'danger', 'bounced' => 'danger']),
                    TextEntry::make('score')->label('Lead score'),
                    TextEntry::make('last_contacted_at')->dateTime('d M Y, h:i A')->placeholder('Never'),
                    TextEntry::make('next_followup_at')->label('Next follow-up')->dateTime('d M Y, h:i A')->placeholder('—'),
                    TextEntry::make('created_at')->label('Added')->dateTime('d M Y, h:i A'),
                ]),
            ]),
            Section::make('📝 Notes')->schema([
                TextEntry::make('relevance_note')->label('Relevance / personalization hook')->placeholder('—'),
                TextEntry::make('notes')->placeholder('—'),
                TextEntry::make('proposal_link')->label('Personalized proposal link')
                    ->state(fn ($record) => $record->proposalUrl())
                    ->url(fn ($record) => $record->proposalUrl())->openUrlInNewTab()->copyable(),
            ]),
        ]);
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
            'view' => ViewOutreachLead::route('/{record}'),
            'edit' => EditOutreachLead::route('/{record}/edit'),
        ];
    }
}
