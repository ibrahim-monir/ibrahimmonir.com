<?php

namespace App\Filament\Resources\BqTeachers\Pages;

use App\Filament\Resources\BqTeachers\BqTeacherResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBqTeachers extends ListRecords
{
    protected static string $resource = BqTeacherResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
