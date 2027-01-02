<?php

namespace App\Filament\Resources\BqTeachers;

use App\Filament\Resources\BqTeachers\Pages\CreateBqTeacher;
use App\Filament\Resources\BqTeachers\Pages\EditBqTeacher;
use App\Filament\Resources\BqTeachers\Pages\ListBqTeachers;
use App\Models\BqTeacher;
use App\Models\User;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\BooleanColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class BqTeacherResource extends Resource
{
    protected static ?string $model = BqTeacher::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'Teachers';
    protected static ?string $modelLabel = 'Teacher';
    protected static ?string $pluralModelLabel = 'Teachers';
    protected static string|\UnitEnum|null $navigationGroup = 'Quran Academy';
    protected static ?int $navigationSort = 4;
    protected static ?string $slug = 'quran-academy-teachers';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Teacher Profile')->schema([
                    Grid::make(2)->schema([
                        TextInput::make('name')->required()->maxLength(255),
                        TextInput::make('title')->label('Title / Designation')->maxLength(255),
                    ]),
                    Select::make('user_id')
                        ->label('Linked User Account')
                        ->options(fn () => User::query()
                            ->whereIn('role', ['teacher', 'admin'])
                            ->orderBy('name')
                            ->get()
                            ->mapWithKeys(fn (User $user) => [$user->id => $user->name . ' (' . $user->email . ' · ' . $user->role . ')']))
                        ->searchable()
                        ->nullable()
                        ->helperText('Teacher dashboard access-er jonno role=teacher user account link korun.'),
                    TextInput::make('expertise')->maxLength(255),
                    Textarea::make('bio')->rows(4),
                    TextInput::make('photo')->label('Photo URL / Path')->maxLength(500)->nullable(),
                    Grid::make(2)->schema([
                        TextInput::make('sort_order')->label('Sort Order')->numeric()->default(0),
                        Toggle::make('is_active')->label('Active')->default(true),
                    ]),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable()
                    ->description(fn (BqTeacher $record) => $record->title),
                TextColumn::make('expertise')->searchable(),
                TextColumn::make('user.email')->label('Linked Account')->placeholder('—'),
                TextColumn::make('courses_count')->label('Courses')->counts('courses')->sortable(),
                BooleanColumn::make('is_active')->label('Active'),
                TextColumn::make('sort_order')->label('Sort')->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('is_active')->label('Active'),
            ])
            ->defaultSort('sort_order', 'asc')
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
            'index' => ListBqTeachers::route('/'),
            'create' => CreateBqTeacher::route('/create'),
            'edit' => EditBqTeacher::route('/{record}/edit'),
        ];
    }
}
