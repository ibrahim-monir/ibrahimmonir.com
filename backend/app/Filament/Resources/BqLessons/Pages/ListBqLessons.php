<?php

namespace App\Filament\Resources\BqLessons\Pages;

use App\Filament\Resources\BqLessons\BqLessonResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBqLessons extends ListRecords
{
    protected static string $resource = BqLessonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
