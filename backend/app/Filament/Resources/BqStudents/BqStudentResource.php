<?php

namespace App\Filament\Resources\BqStudents;

use App\Filament\Resources\BqStudents\Pages\EditBqStudent;
use App\Filament\Resources\BqStudents\Pages\ListBqStudents;
use App\Models\BqEnrollment;
use App\Models\User;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/**
 * Quran Academy students = users with role=student (created by enrollment).
 * Read/manage only: no create page, name + email editable.
 */
class BqStudentResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationLabel = 'Students';
    protected static ?string $modelLabel = 'Student';
    protected static ?string $pluralModelLabel = 'Students';
    protected static string|\UnitEnum|null $navigationGroup = 'Quran Academy';
    protected static ?int $navigationSort = 5;
    protected static ?string $slug = 'quran-academy-students';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('role', 'student');
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Student')->schema([
                    TextInput::make('name')->required()->maxLength(255),
                    TextInput::make('email')
                        ->email()
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('email')->searchable()->sortable(),
                TextColumn::make('enrollments_count')
                    ->label('Enrollments')
                    ->state(fn (User $record) => BqEnrollment::where('user_id', $record->id)->count()),
                TextColumn::make('active_enrollments_count')
                    ->label('Active')
                    ->state(fn (User $record) => BqEnrollment::where('user_id', $record->id)
                        ->where('status', 'active')->count()),
                TextColumn::make('created_at')->label('Joined')->dateTime('d M Y')->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                EditAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBqStudents::route('/'),
            'edit' => EditBqStudent::route('/{record}/edit'),
        ];
    }
}
