<?php

namespace App\Filament\Resources\BqLessons;

use App\Filament\Resources\BqLessons\Pages\CreateBqLesson;
use App\Filament\Resources\BqLessons\Pages\EditBqLesson;
use App\Filament\Resources\BqLessons\Pages\ListBqLessons;
use App\Models\BqCourse;
use App\Models\BqLesson;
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

class BqLessonResource extends Resource
{
    protected static ?string $model = BqLesson::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-play-circle';
    protected static ?string $navigationLabel = 'Lessons';
    protected static ?string $modelLabel = 'Lesson';
    protected static ?string $pluralModelLabel = 'Lessons';
    protected static string|\UnitEnum|null $navigationGroup = 'Quran Academy';
    protected static ?int $navigationSort = 3;
    protected static ?string $slug = 'quran-academy-lessons';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Lesson')->schema([
                    Select::make('course_id')
                        ->label('Course')
                        ->options(fn () => BqCourse::query()->orderBy('sort_order')->pluck('title_bn', 'id'))
                        ->searchable()
                        ->required(),
                    TextInput::make('title')->required()->maxLength(255),
                    Textarea::make('description')->rows(3),
                    TextInput::make('video_url')
                        ->label('Video URL')
                        ->url()
                        ->nullable()
                        ->helperText('Locked lesson-er video URL sudhu active enrollment / teacher / admin dekhte pabe.'),
                    Grid::make(3)->schema([
                        TextInput::make('duration_min')->label('Duration (minutes)')->numeric()->default(0),
                        TextInput::make('sort_order')->label('Sort Order')->numeric()->default(0),
                        Toggle::make('is_free')->label('Free Preview')->default(false),
                    ]),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sort_order')->label('#')->sortable(),
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('course.title_bn')->label('Course')->searchable(),
                TextColumn::make('duration_min')->label('Duration')->suffix(' min')->sortable(),
                BooleanColumn::make('is_free')->label('Free'),
                TextColumn::make('video_url')->label('Video')
                    ->state(fn (BqLesson $record) => $record->video_url ? 'Set' : '—')
                    ->badge()
                    ->color(fn (?string $state) => $state === 'Set' ? 'success' : 'gray'),
            ])
            ->filters([
                SelectFilter::make('course_id')
                    ->label('Course')
                    ->options(fn () => BqCourse::query()->orderBy('sort_order')->pluck('title_bn', 'id')),
                TernaryFilter::make('is_free')->label('Free Preview'),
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
            'index' => ListBqLessons::route('/'),
            'create' => CreateBqLesson::route('/create'),
            'edit' => EditBqLesson::route('/{record}/edit'),
        ];
    }
}
