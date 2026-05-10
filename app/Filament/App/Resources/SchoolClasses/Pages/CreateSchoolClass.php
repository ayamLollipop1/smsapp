<?php

namespace App\Filament\App\Resources\SchoolClasses\Pages;

use App\Filament\App\Resources\SchoolClasses\SchoolClassResource;
use App\Filament\Concerns\AssignsCurrentSchool;
use Filament\Resources\Pages\CreateRecord;

class CreateSchoolClass extends CreateRecord
{
    use AssignsCurrentSchool;

    protected static string $resource = SchoolClassResource::class;
}
