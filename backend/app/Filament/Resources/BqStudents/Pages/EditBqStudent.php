<?php

namespace App\Filament\Resources\BqStudents\Pages;

use App\Filament\Resources\BqStudents\BqStudentResource;
use Filament\Resources\Pages\EditRecord;

class EditBqStudent extends EditRecord
{
    protected static string $resource = BqStudentResource::class;

    // No delete action: removing a student would cascade-delete their
    // enrollments and payments. Cancel the enrollment instead.
}
