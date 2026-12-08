<?php

use App\Models\BusinessProfile;
use App\Models\CommitteeMember;
use App\Models\News;
use App\Models\Programme;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

// Committee, programmes and donations are on in phpunit.xml.
beforeEach(function () {
    $this->seed(PermissionSeeder::class);
    $user = User::factory()->create();
    $user->assignRole(Role::create(['name' => 'Super Admin']));
    $this->actingAs($user);
});

test('lang=all returns every translation', function () {
    News::create(['title' => ['en' => 'Hello', 'si' => 'ආයුබෝවන්'], 'published_at' => '2026-12-01', 'status' => 'active']);

    $this->getJson('/api/news?lang=all')->assertJsonPath('data.news.0.title', ['en' => 'Hello', 'si' => 'ආයුබෝවන්']);
});

test('news gets a unique slug from its title and can be fetched by it', function () {
    $first = News::create(['title' => ['en' => 'Rice Drive'], 'published_at' => '2026-12-01', 'status' => 'active']);
    $second = News::create(['title' => ['en' => 'Rice Drive'], 'published_at' => '2026-12-02', 'status' => 'active']);

    expect($first->slug)->toBe('rice-drive')->and($second->slug)->toBe('rice-drive-2');

    $this->getJson('/api/news/rice-drive-2')->assertOk()->assertJsonPath('data.news.id', $second->id);
    $this->getJson('/api/news/'.$first->id)->assertOk()->assertJsonPath('data.news.slug', 'rice-drive');
});

test('news form saves category and featured', function () {
    $this->post('/news', [
        'title' => ['en' => 'Hello'],
        'category' => 'notice',
        'featured' => '1',
        'published_at' => '2026-12-01',
        'status' => 'active',
    ])->assertJsonPath('success', true);

    expect(News::first())->category->toBe('notice')->featured->toBeTrue();

    $this->post('/news', ['title' => ['en' => 'X'], 'category' => 'gossip', 'published_at' => '2026-12-01', 'status' => 'active'])
        ->assertStatus(422);
});

test('committee members can be created and only active ones are public, in order', function () {
    Storage::fake('public');

    $this->post('/committee', [
        'name' => 'Ann Perera',
        'role' => ['en' => 'Chair', 'si' => 'සභාපති'],
        'photo' => UploadedFile::fake()->image('ann.jpg'),
        'order' => 2,
        'status' => 'active',
    ])->assertJsonPath('success', true);
    CommitteeMember::create(['name' => 'Ben', 'role' => ['en' => 'Treasurer'], 'order' => 1, 'status' => 'active']);
    CommitteeMember::create(['name' => 'Hidden', 'role' => ['en' => 'X'], 'status' => 'inactive']);

    $this->get('/committee')->assertOk()->assertSee('Ann Perera');
    $this->getJson('/api/committee?lang=si')
        ->assertJsonCount(2, 'data.members')
        ->assertJsonPath('data.members.0.name', 'Ben')
        ->assertJsonPath('data.members.1.role', 'සභාපති')
        ->assertJsonPath('data.members.1.photo_url', fn ($url) => str_contains($url, '/storage/committee/'));
});

test('programmes need a unique slug and are listed in order', function () {
    $this->post('/programmes', ['slug' => 'food', 'title' => ['en' => 'Food'], 'order' => 1, 'status' => 'active'])
        ->assertJsonPath('success', true);
    $this->post('/programmes', ['slug' => 'food', 'title' => ['en' => 'Again'], 'order' => 0, 'status' => 'active'])
        ->assertStatus(422);
    Programme::create(['slug' => 'education', 'title' => ['en' => 'Education'], 'order' => 0, 'status' => 'active']);

    $this->get('/programmes')->assertOk()->assertSee('Food');
    $this->getJson('/api/programmes')->assertJsonCount(2, 'data.programmes')
        ->assertJsonPath('data.programmes.0.slug', 'education');
});

test('business profile api exposes tiktok and bank details', function () {
    BusinessProfile::factory()->create([
        'name' => ['en' => 'Redeemed'],
        'tiktok_url' => 'https://tiktok.com/@r2r',
        'bank_name' => 'BOC',
        'account_number' => '123',
        'donation_instructions' => ['en' => 'Use your name as reference'],
    ]);

    $this->getJson('/api/business-profile')
        ->assertJsonPath('data.business_profile.social_links.tiktok', 'https://tiktok.com/@r2r')
        ->assertJsonPath('data.business_profile.bank_name', 'BOC')
        ->assertJsonPath('data.business_profile.donation_instructions', 'Use your name as reference');
});
