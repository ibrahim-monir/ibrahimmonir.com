<?php

namespace App\Filament\Resources\Products\Tables;

use App\Filament\Resources\Products\Schemas\ProductForm;
use App\Models\Product;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\BooleanColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')->size(48)->rounded(),
                TextColumn::make('title')->searchable()->sortable()
                    ->description(fn (Product $r) => '/products/' . $r->slug),
                TextColumn::make('category')->badge()
                    ->formatStateUsing(fn (?string $state) => ProductForm::categories()[$state] ?? $state),
                TextColumn::make('price_label')->label('Price')
                    ->state(fn (Product $r) => $r->displayPrice()),
                TextColumn::make('downloads')->sortable(),
                BooleanColumn::make('is_featured')->label('Featured'),
                BooleanColumn::make('is_active')->label('Active'),
                TextColumn::make('sort_order')->label('Sort')->sortable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')->date()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category')->options(ProductForm::categories()),
                TernaryFilter::make('is_featured')->label('Featured'),
                TernaryFilter::make('is_active')->label('Active'),
            ])
            ->defaultSort('sort_order', 'asc')
            ->recordActions([
                Action::make('landing')
                    ->label('Landing')
                    ->icon('heroicon-o-globe-alt')
                    ->url(fn (Product $r) => $r->landingUrl())
                    ->openUrlInNewTab(),
                EditAction::make(),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
