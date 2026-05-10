<?php

namespace App\Filament\App\Resources\Subjects\Pages;

use App\Filament\App\Resources\Subjects\SubjectResource;
use App\Filament\Concerns\AssignsCurrentSchool;
use Filament\Resources\Pages\CreateRecord;

class CreateSubject extends CreateRecord
{
    use AssignsCurrentSchool;

    protected static string $resource = SubjectResource::class;
}
