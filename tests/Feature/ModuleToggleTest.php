<?php

use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

// Modules are read at boot, so the app must be rebooted after changing the env.
beforeEach(function () {
    putenv('MODULE_VIDEOS=false');
    // The in-memory SQLite PDO is shared across app instances; end RefreshDatabase's open transaction first.
    $this->app['db']->connection()->rollBack();
    $this->refreshApplication();
    $this->setUpTraits();
});

afterEach(fn () => putenv('MODULE_VIDEOS'));

test('a disabled module has no routes or permissions', function () {
    $this->seed(PermissionSeeder::class);

    expect(Route::has('videos.index'))->toBeFalse()
        ->and(Route::has('api.videos.index'))->toBeFalse()
        ->and(Route::has('gallery.index'))->toBeTrue()
        ->and(config('custom.permissions'))->not->toHaveKey('Videos')
        ->and(Permission::where('name', 'view videos')->exists())->toBeFalse();
});

test('a disabled module is denied even to super admin', function () {
    $user = User::factory()->create();
    $user->assignRole(Role::create(['name' => 'Super Admin']));

    expect($user->can('view videos'))->toBeFalse()
        ->and($user->can('view gallery'))->toBeTrue();

    $this->actingAs($user)->get('/')->assertOk()->assertDontSee('Manage Videos');
});
