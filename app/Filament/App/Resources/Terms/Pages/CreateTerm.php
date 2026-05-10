<?php

namespace App\Filament\App\Resources\Terms\Pages;

use App\Filament\App\Resources\Terms\TermResource;
use App\Filament\Concerns\AssignsCurrentSchool;
use Filament\Resources\Pages\CreateRecord;

class CreateTerm extends CreateRecord
{
    use AssignsCurrentSchool;

    protected static string $resource = TermResource::class;
}
