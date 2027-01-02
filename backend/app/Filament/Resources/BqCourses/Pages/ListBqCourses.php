<?php

namespace App\Filament\Resources\BqCourses\Pages;

use App\Filament\Resources\BqCourses\BqCourseResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBqCourses extends ListRecords
{
    protected static string $resource = BqCourseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
