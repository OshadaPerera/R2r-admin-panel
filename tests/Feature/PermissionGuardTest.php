<?php

use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Spatie\Permission\Models\Role;

$adminPages = ['/users', '/roles', '/business-profile', '/reviews', '/what-we-do', '/gallery', '/slider', '/videos', '/news', '/news/create', '/languages', '/languages/create'];

beforeEach(fn () => $this->seed(PermissionSeeder::class));

test('guests are redirected to login', function (string $uri) {
    $this->get($uri)->assertRedirect('/login');
})->with($adminPages);

test('users without the permission get 403', function (string $uri) {
    $this->actingAs(User::factory()->create())->get($uri)->assertForbidden();
})->with($adminPages);

test('super admin can open every admin page', function (string $uri) {
    $user = User::factory()->create();
    $user->assignRole(Role::create(['name' => 'Super Admin']));

    $this->actingAs($user)->get($uri)->assertOk();
})->with($adminPages);

test('maintenance routes need super admin', function (string $uri) {
    $this->get($uri)->assertRedirect('/login');
    $this->actingAs(User::factory()->create())->get($uri)->assertForbidden();
})->with(['/clear-cache', '/run-storage-link']);
