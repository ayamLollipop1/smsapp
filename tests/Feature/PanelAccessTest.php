<?php

use App\Models\School;
use App\Models\User;
use Filament\Panel;

function panelWithId(string $id): Panel
{
    return (new Panel)->id($id);
}

test('owner users access only the admin panel', function () {
    $user = User::factory()->create(['is_owner' => true]);

    expect($user->canAccessPanel(panelWithId('admin')))->toBeTrue()
        ->and($user->canAccessPanel(panelWithId('app')))->toBeFalse()
        ->and($user->canAccessPanel(panelWithId('teacher')))->toBeFalse();
});

test('headteachers access only the app panel', function () {
    $school = School::factory()->create();
    $user = User::factory()->create();

    $user->schools()->attach($school, ['role' => 'headteacher']);

    expect($user->canAccessPanel(panelWithId('admin')))->toBeFalse()
        ->and($user->canAccessPanel(panelWithId('app')))->toBeTrue()
        ->and($user->canAccessPanel(panelWithId('teacher')))->toBeFalse();
});

test('teachers access only the teacher panel', function () {
    $school = School::factory()->create();
    $user = User::factory()->create();

    $user->schools()->attach($school, ['role' => 'teacher']);

    expect($user->canAccessPanel(panelWithId('admin')))->toBeFalse()
        ->and($user->canAccessPanel(panelWithId('app')))->toBeFalse()
        ->and($user->canAccessPanel(panelWithId('teacher')))->toBeTrue();
});
