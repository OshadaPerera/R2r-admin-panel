<?php

use App\Models\News;
use App\Models\User;
use App\Models\Video;
use Database\Seeders\PermissionSeeder;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
    $user = User::factory()->create();
    $user->assignRole(Role::create(['name' => 'Super Admin']));
    $this->actingAs($user);
});

test('news form shows one input per language', function () {
    $this->get('/news/create')->assertOk()
        ->assertSee('name="title[en]"', false)
        ->assertSee('name="title[si]"', false)
        ->assertSee('name="title[ta]"', false);
});

test('news can be created with only the default language', function () {
    $this->post('/news', [
        'title' => ['en' => 'Hello', 'si' => 'ආයුබෝවන්', 'ta' => null],
        'published_at' => '2026-12-01',
        'status' => 'active',
    ])->assertJsonPath('success', true);

    expect(News::first()->title)->toBe(['en' => 'Hello', 'si' => 'ආයුබෝවන්', 'ta' => null]);
});

test('news without the default language title is rejected', function () {
    $this->post('/news', [
        'title' => ['si' => 'ආයුබෝවන්'],
        'published_at' => '2026-12-01',
        'status' => 'active',
    ])->assertStatus(422);

    expect(News::count())->toBe(0);
});

test('unknown language codes are rejected', function () {
    $this->post('/news', [
        'title' => ['en' => 'Hello', 'xx' => 'nope'],
        'published_at' => '2026-12-01',
        'status' => 'active',
    ])->assertStatus(422);
});

test('api returns the requested language and falls back to the default', function () {
    News::create(['title' => ['en' => 'Hello', 'si' => 'ආයුබෝවන්'], 'published_at' => '2026-12-01', 'status' => 'active']);
    News::create(['title' => ['en' => 'Hidden'], 'published_at' => '2026-12-02', 'status' => 'inactive']);

    $this->getJson('/api/news?lang=si')->assertJsonCount(1, 'data.news')->assertJsonPath('data.news.0.title', 'ආයුබෝවන්');
    $this->getJson('/api/news?lang=ta')->assertJsonPath('data.news.0.title', 'Hello');
    $this->getJson('/api/news')->assertJsonPath('data.news.0.title', 'Hello');
});

test('existing modules accept per-language input and the api localizes it', function () {
    $this->post('/videos', [
        'title' => ['en' => 'Sermon', 'ta' => 'பிரசங்கம்'],
        'url' => 'https://www.youtube.com/embed/abc',
        'status' => 'active',
    ])->assertJsonPath('success', true);

    $this->getJson('/api/videos?lang=ta')->assertJsonPath('data.videos.0.title', 'பிரசங்கம்');
    $this->getJson('/api/videos?lang=si')->assertJsonPath('data.videos.0.title', 'Sermon');
    $this->get('/videos/'.Video::first()->id.'/edit')->assertOk()->assertSee('பிரசங்கம்');
});

test('gallery albums store titles per language', function () {
    $this->post('/gallery', [
        'title' => ['en' => 'Camp', 'si' => 'කඳවුර'],
        'status' => 'active',
    ])->assertJsonPath('success', true);

    $this->getJson('/api/gallery?lang=si')->assertJsonPath('data.albums.0.title', 'කඳවුර');
    $this->get('/gallery')->assertOk()->assertSee('Camp');
});
