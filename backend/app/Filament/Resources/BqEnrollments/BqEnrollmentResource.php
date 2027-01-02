<?php

namespace App\Filament\Resources\BqEnrollments;

use App\Filament\Resources\BqEnrollments\Pages\CreateBqEnrollment;
use App\Filament\Resources\BqEnrollments\Pages\EditBqEnrollment;
use App\Filament\Resources\BqEnrollments\Pages\ListBqEnrollments;
use App\Models\BqCourse;
use App\Models\BqEnrollment;
use App\Models\User;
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

class BqEnrollmentResource extends Resource
{
    protected static ?string $model = BqEnrollment::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationLabel = 'Enrollments';
    protected static ?string $modelLabel = 'Enrollment';
    protected static ?string $pluralModelLabel = 'Enrollments';
    protected static string|\UnitEnum|null $navigationGroup = 'Quran Academy';
    protected static ?int $navigationSort = 6;
    protected static ?string $slug = 'quran-academy-enrollments';

    public static function statuses(): array
    {
        return [
            'pending' => 'Pending',
            'active' => 'Active',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
        ];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Enrollment')
                    ->description('Payment verify kore status Active korlei student-er sob lesson unlock hobe.')
                    ->schema([
                        Grid::make(2)->schema([
                            Select::make('user_id')
                                ->label('Student Account')
                                ->options(fn () => User::query()
                                    ->where('role', 'student')
                                    ->orderBy('name')
                                    ->get()
                                    ->mapWithKeys(fn (User $user) => [$user->id => $user->name . ' (' . $user->email . ')']))
                                ->searchable()
                                ->required(),
                            Select::make('course_id')
                                ->label('Course')
                                ->options(fn () => BqCourse::query()->orderBy('sort_order')->pluck('title_bn', 'id'))
                                ->searchable()
                                ->required(),
                        ]),
                        Grid::make(2)->schema([
                            TextInput::make('student_name')->required()->maxLength(255),
                            TextInput::make('phone')->required()->maxLength(30),
                            TextInput::make('email')->email()->required()->maxLength(255),
                            TextInput::make('guardian_name')->label('Guardian Name')->maxLength(255)->nullable(),
                            TextInput::make('age')->numeric()->nullable(),
                            TextInput::make('schedule')->label('Preferred Schedule')->maxLength(255)->nullable(),
                        ]),
                        TextInput::make('address')->maxLength(500)->nullable(),
                        Grid::make(2)->schema([
                            Select::make('status')
                                ->options(self::statuses())
                                ->default('pending')
                                ->required(),
                            TextInput::make('amount')->label('Amount (৳)')->numeric()->prefix('৳')->default(0)->required(),
                        ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student_name')->label('Student')->searchable()->sortable()
                    ->description(fn (BqEnrollment $record) => $record->phone . ' · ' . $record->email),
                TextColumn::make('course.title_bn')->label('Course')->searchable(),
                TextColumn::make('status')->badge()
                    ->formatStateUsing(fn (?string $state) => self::statuses()[$state] ?? $state)
                    ->color(fn (?string $state) => match ($state) {
                        'active' => 'success',
                        'pending' => 'warning',
                        'completed' => 'info',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('amount')->prefix('৳')->sortable(),
                TextColumn::make('schedule')->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')->label('Enrolled')->dateTime('d M Y, h:i A')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(self::statuses()),
                SelectFilter::make('course_id')
                    ->label('Course')
                    ->options(fn () => BqCourse::query()->orderBy('sort_order')->pluck('title_bn', 'id')),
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
            'index' => ListBqEnrollments::route('/'),
            'create' => CreateBqEnrollment::route('/create'),
            'edit' => EditBqEnrollment::route('/{record}/edit'),
        ];
    }
}
