<?php

use App\Models\Review;

test('public list endpoints respond without auth', function (string $uri) {
    $this->getJson($uri)->assertOk()->assertJsonPath('success', true);
})->with(['/api/what-we-do', '/api/gallery', '/api/reviews', '/api/videos', '/api/slider', '/api/news', '/api/languages']);

test('public show endpoints return 404 for missing records', function (string $uri) {
    $this->getJson($uri)->assertNotFound()->assertJsonPath('success', false);
})->with(['/api/what-we-do/999', '/api/gallery/999', '/api/videos/999', '/api/slider/999', '/api/news/999']);

test('public can submit a review', function () {
    $this->postJson('/api/reviews', ['name' => 'Ann', 'message' => 'Great', 'rating' => 5])
        ->assertJsonPath('success', true);

    expect(Review::where('name', 'Ann')->exists())->toBeTrue();
});

test('review submission rejects an out of range rating', function () {
    $this->postJson('/api/reviews', ['name' => 'Ann', 'message' => 'Great', 'rating' => 9])
        ->assertJsonPath('success', false);

    expect(Review::count())->toBe(0);
});
