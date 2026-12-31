<?php

namespace App\Filament\Resources\OutreachSuppressions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OutreachSuppressionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('email')->searchable(),
                TextColumn::make('reason')->badge(),
                TextColumn::make('created_at')->label('Suppressed')->dateTime('d M Y')->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('reason')->options([
                    'manual' => 'Manual', 'unsubscribe' => 'Unsubscribe',
                    'bounce' => 'Bounce', 'complaint' => 'Complaint',
                ]),
            ])
            ->recordActions([DeleteAction::make()])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }
}
