<?php

namespace App\Filament\App\Resources\Students\Pages;

use App\Filament\App\Resources\Students\StudentResource;
use App\Filament\Concerns\AssignsCurrentSchool;
use Filament\Resources\Pages\CreateRecord;

class CreateStudent extends CreateRecord
{
    use AssignsCurrentSchool;

    protected static string $resource = StudentResource::class;
}
