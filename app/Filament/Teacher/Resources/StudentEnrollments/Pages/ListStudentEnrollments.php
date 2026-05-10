<?php

namespace App\Filament\Teacher\Resources\StudentEnrollments\Pages;

use App\Filament\Teacher\Resources\StudentEnrollments\StudentEnrollmentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStudentEnrollments extends ListRecords
{
    protected static string $resource = StudentEnrollmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
