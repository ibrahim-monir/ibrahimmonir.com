<?php

namespace App\Filament\Resources\BqPayments;

use App\Filament\Resources\BqPayments\Pages\CreateBqPayment;
use App\Filament\Resources\BqPayments\Pages\EditBqPayment;
use App\Filament\Resources\BqPayments\Pages\ListBqPayments;
use App\Models\BqEnrollment;
use App\Models\BqPayment;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BqPaymentResource extends Resource
{
    protected static ?string $model = BqPayment::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $navigationLabel = 'Payments';
    protected static ?string $modelLabel = 'Payment';
    protected static ?string $pluralModelLabel = 'Payments';
    protected static string|\UnitEnum|null $navigationGroup = 'Quran Academy';
    protected static ?int $navigationSort = 7;
    protected static ?string $slug = 'quran-academy-payments';

    public static function methods(): array
    {
        return [
            'bkash' => 'bKash',
            'nagad' => 'Nagad',
            'rocket' => 'Rocket',
            'cod' => 'Cash on Delivery',
            'bank' => 'Bank Transfer',
        ];
    }

    public static function statuses(): array
    {
        return [
            'pending' => 'Pending',
            'verified' => 'Verified',
            'rejected' => 'Rejected',
        ];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Payment')
                    ->description('Txn ID miliye status Verified korun, tarpor enrollment Active korun.')
                    ->schema([
                        Select::make('enrollment_id')
                            ->label('Enrollment')
                            ->options(fn () => BqEnrollment::query()
                                ->with('course:id,title_bn')
                                ->orderByDesc('id')
                                ->limit(500)
                                ->get()
                                ->mapWithKeys(fn (BqEnrollment $enrollment) => [
                                    $enrollment->id => '#' . $enrollment->id . ' · ' . $enrollment->student_name
                                        . ' — ' . ($enrollment->course?->title_bn ?? 'Course'),
                                ]))
                            ->searchable()
                            ->required(),
                        Grid::make(2)->schema([
                            Select::make('method')
                                ->options(self::methods())
                                ->required(),
                            TextInput::make('txn_id')->label('Transaction ID')->maxLength(100)->nullable(),
                            TextInput::make('amount')->label('Amount (৳)')->numeric()->prefix('৳')->default(0)->required(),
                            Select::make('status')
                                ->options(self::statuses())
                                ->default('pending')
                                ->required(),
                        ]),
                        TextInput::make('note')->maxLength(500)->nullable(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('enrollment.student_name')->label('Student')->searchable()
                    ->description(fn (BqPayment $record) => $record->enrollment?->course?->title_bn),
                TextColumn::make('method')->badge()
                    ->formatStateUsing(fn (?string $state) => self::methods()[$state] ?? $state),
                TextColumn::make('txn_id')->label('Txn ID')->searchable()->placeholder('—')->copyable(),
                TextColumn::make('amount')->prefix('৳')->sortable(),
                TextColumn::make('status')->badge()
                    ->formatStateUsing(fn (?string $state) => self::statuses()[$state] ?? $state)
                    ->color(fn (?string $state) => match ($state) {
                        'verified' => 'success',
                        'pending' => 'warning',
                        'rejected' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('created_at')->dateTime('d M Y, h:i A')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(self::statuses()),
                SelectFilter::make('method')->options(self::methods()),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBqPayments::route('/'),
            'create' => CreateBqPayment::route('/create'),
            'edit' => EditBqPayment::route('/{record}/edit'),
        ];
    }
}
