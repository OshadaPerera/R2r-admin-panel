<?php

use App\Models\Language;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
    $user = User::factory()->create();
    $user->assignRole(Role::create(['name' => 'Super Admin']));
    $this->actingAs($user);
});

test('english, sinhala and tamil exist after migrating, english is default', function () {
    expect(Language::orderBy('sort_order')->pluck('code')->all())->toBe(['en', 'si', 'ta'])
        ->and(Language::defaultCode())->toBe('en');
});

test('adding a language adds its input to translatable forms', function () {
    $this->post('/languages', ['name' => 'French', 'code' => 'fr', 'status' => 'active'])
        ->assertJsonPath('success', true);

    $this->get('/news/create')->assertSee('name="title[fr]"', false);
});

test('the default language cannot be deleted', function () {
    $this->delete('/languages/'.Language::where('code', 'en')->value('id'))->assertStatus(422);

    expect(Language::where('code', 'en')->exists())->toBeTrue();
});

test('making a language default unsets the previous default', function () {
    $si = Language::where('code', 'si')->firstOrFail();

    $this->put("/languages/$si->id", ['name' => 'Sinhala', 'status' => 'active', 'is_default' => '1'])
        ->assertJsonPath('success', true);

    expect(Language::defaultCode())->toBe('si')
        ->and(Language::where('is_default', true)->count())->toBe(1);
});

test('the default flag cannot be removed directly', function () {
    $en = Language::where('code', 'en')->firstOrFail();

    $this->put("/languages/$en->id", ['name' => 'English', 'status' => 'active'])->assertStatus(422);
});

test('the admin ui switches language from the header', function () {
    $this->from('/news')->post('/locale', ['locale' => 'si'])->assertRedirect('/news');

    $this->get('/news')->assertOk()->assertSee('පුවත් කළමනාකරණය')->assertSee('lang="si"', false);
});

test('switching to an unknown or inactive language is refused', function () {
    Language::where('code', 'ta')->update(['status' => 'inactive']);

    $this->post('/locale', ['locale' => 'ta'])->assertStatus(422);
    $this->post('/locale', ['locale' => 'xx'])->assertStatus(422);
});
