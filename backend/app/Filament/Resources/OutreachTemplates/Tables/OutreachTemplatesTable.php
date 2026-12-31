<?php

namespace App\Filament\Resources\OutreachTemplates\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OutreachTemplatesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('language')->badge()->sortable(),
                TextColumn::make('segment')->badge()->placeholder('—'),
                TextColumn::make('subject')->limit(50)->toggleable(),
                IconColumn::make('is_active')->label('Active')->boolean(),
                TextColumn::make('messages_count')->label('Sent')
                    ->counts('messages')->sortable(),
            ])
            ->defaultSort('language')
            ->filters([
                SelectFilter::make('language')->options(['bn' => 'Bangla', 'en' => 'English']),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }
}
