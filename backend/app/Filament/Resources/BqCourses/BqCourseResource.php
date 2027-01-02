<?php

namespace App\Filament\Resources\BqCourses;

use App\Filament\Resources\BqCourses\Pages\CreateBqCourse;
use App\Filament\Resources\BqCourses\Pages\EditBqCourse;
use App\Filament\Resources\BqCourses\Pages\ListBqCourses;
use App\Models\BqCourse;
use App\Models\BqTeacher;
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
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class BqCourseResource extends Resource
{
    protected static ?string $model = BqCourse::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-book-open';
    protected static ?string $navigationLabel = 'Courses';
    protected static ?string $modelLabel = 'Course';
    protected static ?string $pluralModelLabel = 'Courses';
    protected static string|\UnitEnum|null $navigationGroup = 'Quran Academy';
    protected static ?int $navigationSort = 2;
    protected static ?string $slug = 'quran-academy-courses';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Grid::make(2)->schema([
                    Section::make('Course Info')->schema([
                        TextInput::make('title_bn')
                            ->label('Title (Bangla)')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('title_en')
                            ->label('Title (English)')
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, callable $get, callable $set) {
                                if (! $get('slug')) {
                                    $set('slug', Str::slug((string) $state));
                                }
                            }),
                        TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255)
                            ->helperText('Public URL: /quran-academy/courses/{slug}'),
                        Select::make('teacher_id')
                            ->label('Teacher')
                            ->options(fn () => BqTeacher::query()->orderBy('sort_order')->pluck('name', 'id'))
                            ->searchable()
                            ->nullable(),
                        TextInput::make('subtitle')->maxLength(255),
                        Grid::make(2)->schema([
                            TextInput::make('category')->maxLength(100),
                            TextInput::make('level')->maxLength(100),
                        ]),
                    ]),

                    Section::make('Price & Schedule')->schema([
                        Grid::make(2)->schema([
                            TextInput::make('price')->label('Price (৳)')->numeric()->prefix('৳')->default(0)->required(),
                            TextInput::make('old_price')->label('Old Price (৳)')->numeric()->prefix('৳')->nullable(),
                        ]),
                        Grid::make(2)->schema([
                            TextInput::make('duration_label')->label('Duration')->placeholder('৩ মাস')->maxLength(100),
                            TextInput::make('total_hours_label')->label('Total Hours')->placeholder('৩৬+ ঘণ্টা')->maxLength(100),
                        ]),
                        TextInput::make('sort_order')->label('Sort Order')->numeric()->default(0),
                        Toggle::make('is_featured')->label('Featured')->default(false),
                        Toggle::make('is_active')->label('Active')->default(true),
                    ]),
                ]),

                Section::make('Description & Features')->schema([
                    Textarea::make('description')->rows(5),
                    Textarea::make('features')
                        ->label('Features (proti line-e ekta)')
                        ->rows(5),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title_bn')->label('Course')->searchable()->sortable()
                    ->description(fn (BqCourse $record) => '/quran-academy/courses/' . $record->slug),
                TextColumn::make('teacher.name')->label('Teacher')->searchable(),
                TextColumn::make('category')->badge(),
                TextColumn::make('price')->label('Price')->prefix('৳')->sortable(),
                TextColumn::make('lessons_count')->label('Lessons')->counts('lessons')->sortable(),
                TextColumn::make('enrollments_count')->label('Enrollments')->counts('enrollments')->sortable(),
                BooleanColumn::make('is_featured')->label('Featured'),
                BooleanColumn::make('is_active')->label('Active'),
                TextColumn::make('sort_order')->label('Sort')->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->options(fn () => BqCourse::query()->whereNotNull('category')
                        ->distinct()->orderBy('category')->pluck('category', 'category')->all()),
                SelectFilter::make('teacher_id')
                    ->label('Teacher')
                    ->options(fn () => BqTeacher::query()->orderBy('sort_order')->pluck('name', 'id')),
                TernaryFilter::make('is_featured')->label('Featured'),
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
            'index' => ListBqCourses::route('/'),
            'create' => CreateBqCourse::route('/create'),
            'edit' => EditBqCourse::route('/{record}/edit'),
        ];
    }
}
