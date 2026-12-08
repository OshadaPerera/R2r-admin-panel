<?php

use App\Http\Controllers\API\BusinessProfileController;
use App\Http\Controllers\API\CommitteeController;
use App\Http\Controllers\API\GalleryController;
use App\Http\Controllers\API\LanguageController;
use App\Http\Controllers\API\NewsController;
use App\Http\Controllers\API\ProgrammeController;
use App\Http\Controllers\API\ReviewController;
use App\Http\Controllers\API\SliderController;
use App\Http\Controllers\API\VideoController;
use App\Http\Controllers\API\WhatWeDoController;
use Illuminate\Support\Facades\Route;

// Public API routes - no authentication required
Route::withoutMiddleware(['auth:sanctum'])->group(function () {
    Route::get('languages', [LanguageController::class, 'index'])->name('api.languages');

    if (module_enabled('news')) {
        Route::apiResource('news', NewsController::class)
            ->only(['index', 'show'])
            ->names('api.news');
    }

    if (module_enabled('what-we-do')) {
        Route::apiResource('what-we-do', WhatWeDoController::class)
            ->only(['index', 'show'])
            ->names('api.what-we-do');
    }

    if (module_enabled('gallery')) {
        Route::apiResource('gallery', GalleryController::class)
            ->only(['index', 'show'])
            ->names('api.gallery');
    }

    if (module_enabled('reviews')) {
        Route::apiResource('reviews', ReviewController::class)
            ->only(['index', 'store'])
            ->names('api.reviews');
    }

    if (module_enabled('videos')) {
        Route::apiResource('videos', VideoController::class)
            ->only(['index', 'show'])
            ->names('api.videos');
    }

    if (module_enabled('slider')) {
        Route::apiResource('slider', SliderController::class)
            ->only(['index', 'show'])
            ->names('api.slider');
    }

    if (module_enabled('committee')) {
        Route::get('committee', [CommitteeController::class, 'index'])->name('api.committee.index');
    }

    if (module_enabled('programmes')) {
        Route::get('programmes', [ProgrammeController::class, 'index'])->name('api.programmes.index');
    }

    if (module_enabled('business-profile')) {
        Route::get('business-profile', [
            BusinessProfileController::class,
            'index',
        ])->name('api.business-profile');
    }
});
