<?php

namespace App\Filament\App\Resources\AcademicYears\Pages;

use App\Filament\App\Resources\AcademicYears\AcademicYearResource;
use App\Filament\Concerns\AssignsCurrentSchool;
use Filament\Resources\Pages\CreateRecord;

class CreateAcademicYear extends CreateRecord
{
    use AssignsCurrentSchool;

    protected static string $resource = AcademicYearResource::class;
}
