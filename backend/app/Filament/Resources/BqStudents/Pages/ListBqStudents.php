<?php

namespace App\Filament\Resources\BqStudents\Pages;

use App\Filament\Resources\BqStudents\BqStudentResource;
use Filament\Resources\Pages\ListRecords;

class ListBqStudents extends ListRecords
{
    protected static string $resource = BqStudentResource::class;
}
