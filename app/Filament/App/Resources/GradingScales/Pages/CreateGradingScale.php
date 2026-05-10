<?php

namespace App\Filament\App\Resources\GradingScales\Pages;

use App\Filament\App\Resources\GradingScales\GradingScaleResource;
use App\Filament\Concerns\AssignsCurrentSchool;
use Filament\Resources\Pages\CreateRecord;

class CreateGradingScale extends CreateRecord
{
    use AssignsCurrentSchool;

    protected static string $resource = GradingScaleResource::class;
}
