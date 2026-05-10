<?php

namespace App\Filament\App\Resources\Teachers\Pages;

use App\Filament\App\Resources\Teachers\TeacherResource;
use App\Filament\Concerns\AttachesTeacherSchoolRole;
use App\Models\User;
use App\Support\PanelSchool;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Hash;

class CreateTeacher extends CreateRecord
{
    use AttachesTeacherSchoolRole;

    protected static string $resource = TeacherResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $user = User::query()->create([
            'name' => $data['account_name'],
            'email' => $data['account_email'],
            'password' => Hash::make($data['account_password']),
        ]);

        $data['school_id'] = PanelSchool::currentSchoolId();
        $data['user_id'] = $user->id;
        $data['email'] = $data['account_email'];

        unset($data['account_name'], $data['account_email'], $data['account_password']);

        return $data;
    }
}
