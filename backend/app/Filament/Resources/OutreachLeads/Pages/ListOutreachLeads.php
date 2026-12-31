<?php

namespace App\Filament\Resources\OutreachLeads\Pages;

use App\Filament\Resources\OutreachLeads\OutreachLeadResource;
use App\Services\OutreachImporter;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Storage;

class ListOutreachLeads extends ListRecords
{
    protected static string $resource = OutreachLeadResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('importCsv')
                ->label('Import CSV')
                ->icon(Heroicon::OutlinedDocumentText)
                ->form([
                    FileUpload::make('csv')
                        ->label('Leads CSV')
                        ->acceptedFileTypes(['text/csv', 'text/plain', 'application/vnd.ms-excel'])
                        ->disk('local')
                        ->directory('outreach-imports')
                        ->required()
                        ->helperText('Header: business_name,niche,country,city,website,website_status,email,email_source_url,phone_whatsapp,social_url,relevance_note,suggested_service,priority,score,notes — duplicates and suppressed emails are skipped.'),
                ])
                ->action(function (array $data): void {
                    $path = is_array($data['csv']) ? reset($data['csv']) : $data['csv'];
                    $fullPath = Storage::disk('local')->path($path);

                    try {
                        $counts = app(OutreachImporter::class)->importFromPath($fullPath);
                    } finally {
                        Storage::disk('local')->delete($path);
                    }

                    Notification::make()
                        ->title("Imported {$counts['imported']} lead(s)")
                        ->body("{$counts['total']} rows: {$counts['duplicates']} duplicates, "
                            . "{$counts['suppressed']} suppressed, {$counts['invalid']} invalid skipped.")
                        ->success()
                        ->send();
                }),
            CreateAction::make(),
        ];
    }
}
