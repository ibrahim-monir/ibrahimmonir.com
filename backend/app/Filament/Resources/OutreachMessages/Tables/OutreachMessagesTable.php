<?php

namespace App\Filament\Resources\OutreachMessages\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class OutreachMessagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->with('lead')
                ->withCount(['opens', 'clicks']))
            ->columns([
                TextColumn::make('lead.business_name')->label('Lead')->searchable()->limit(30),
                TextColumn::make('lead.email')->label('Email')->searchable()->toggleable(),
                TextColumn::make('subject')->limit(45),
                TextColumn::make('status')->badge()
                    ->color(fn (string $state) => match ($state) {
                        'sent', 'delivered' => 'success',
                        'queued' => 'warning',
                        'bounced', 'failed' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('sent_at')->dateTime('d M Y H:i')->sortable()->placeholder('—'),
                TextColumn::make('opens_count')->label('Opens')->sortable(),
                TextColumn::make('clicks_count')->label('Clicks')->sortable(),
                TextColumn::make('error')->label('Failure reason')->wrap()->limit(60)
                    ->tooltip(fn ($record) => $record->error)
                    ->placeholder('—')->toggleable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')->options([
                    'queued' => 'Queued', 'sent' => 'Sent', 'delivered' => 'Delivered',
                    'bounced' => 'Bounced', 'failed' => 'Failed',
                ]),
            ]);
    }
}
