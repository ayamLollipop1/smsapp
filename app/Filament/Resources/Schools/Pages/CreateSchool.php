<?php

namespace App\Filament\Resources\Schools\Pages;

use App\Filament\Resources\Schools\SchoolResource;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Hash;

class CreateSchool extends CreateRecord
{
    protected static string $resource = SchoolResource::class;

    /**
     * @var array{name: string, email: string, password: string}|null
     */
    protected ?array $headteacherData = null;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->headteacherData = [
            'name' => $data['headteacher_name'],
            'email' => $data['headteacher_email'],
            'password' => $data['headteacher_password'],
        ];

        unset($data['headteacher_name'], $data['headteacher_email'], $data['headteacher_password']);

        return $data;
    }

    protected function afterCreate(): void
    {
        if ($this->headteacherData === null) {
            return;
        }

        $headteacher = User::query()->create([
            'name' => $this->headteacherData['name'],
            'email' => $this->headteacherData['email'],
            'password' => Hash::make($this->headteacherData['password']),
        ]);

        $headteacher->schools()->attach($this->record, ['role' => 'headteacher']);
    }
}
