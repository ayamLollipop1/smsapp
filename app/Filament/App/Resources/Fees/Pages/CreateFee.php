<?php

namespace App\Filament\App\Resources\Fees\Pages;

use App\Filament\App\Resources\Fees\FeeResource;
use App\Filament\Concerns\AssignsCurrentSchool;
use Filament\Resources\Pages\CreateRecord;

class CreateFee extends CreateRecord
{
    use AssignsCurrentSchool;

    protected static string $resource = FeeResource::class;
}
