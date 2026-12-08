<?php

use App\Http\Controllers\BusinessProfileController;
use App\Http\Controllers\CommitteeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProgrammeController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\Settings\AppearanceController;
use App\Http\Controllers\Settings\PasswordController;
use App\Http\Controllers\Settings\ProfileController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\WhatWeDoController;
use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

// Route to execute storage link command
Route::middleware(['auth', 'role:Super Admin'])->group(function () {
    Route::get('/run-storage-link', function () {
        if (App::environment('production')) {
            abort(403, 'This action is not allowed in production.');
        }

        try {
            Artisan::call('storage:link');

            return 'Storage link has been created successfully!';
        } catch (Exception $e) {
            return 'Failed to create storage link: '.$e->getMessage();
        }
    });

    // Route to clear various caches
    Route::get('/clear-cache', function () {
        if (App::environment('production')) {
            abort(403, 'This action is not allowed in production.');
        }

        try {
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('route:clear');
            Artisan::call('view:clear');
            Artisan::call('permission:cache-reset');

            return 'All caches have been cleared successfully!';
        } catch (Exception $e) {
            return 'Failed to clear caches: '.$e->getMessage();
        }
    });
});

Route::get('/', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    // Admin UI language switcher (header)
    Route::post('/locale', function (Request $request) {
        $code = $request->string('locale')->toString();
        abort_unless(Language::active()->where('code', $code)->exists(), 422);
        $request->session()->put('locale', $code);

        return back();
    })->name('locale.switch');

    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit')->middleware('can:edit profile settings');
        Route::put('profile', [ProfileController::class, 'update'])->name('profile.update')->middleware('can:edit profile settings');
        Route::delete('profile', [ProfileController::class, 'destroy'])->name('profile.destroy')->middleware('can:edit profile settings');
        Route::get('password', [PasswordController::class, 'edit'])->name('password.edit')->middleware('can:edit password settings');
        Route::put('password', [PasswordController::class, 'update'])->name('password.update')->middleware('can:edit password settings');
        Route::get('appearance', [AppearanceController::class, 'edit'])->name('appearance.edit')->middleware('can:edit appearance settings');
    });

    // User Management Routes
    Route::prefix('users')->name('users.')->controller(UserController::class)->group(function () {
        Route::get('/', 'index')->name('index')->middleware('can:view users');
        Route::get('/create', 'create')->name('create')->middleware('can:create users');
        Route::post('/', 'store')->name('store')->middleware('can:create users');
        Route::get('/{user}/edit', 'edit')->name('edit')->middleware('can:edit users');
        Route::put('/{user}', 'update')->name('update')->middleware('can:edit users');
        Route::delete('/{user}', 'destroy')->name('destroy')->middleware('can:delete users');
    });

    // Role Management Routes
    Route::prefix('roles')->name('roles.')->controller(RoleController::class)->group(function () {
        Route::get('/', 'index')->name('index')->middleware('can:view roles');
        Route::get('/create', 'create')->name('create')->middleware('can:create role');
        Route::post('/', 'store')->name('store')->middleware('can:create role');
        Route::get('/{role}/edit', 'edit')->name('edit')->middleware('can:edit role');
        Route::put('/{role}', 'update')->name('update')->middleware('can:edit role');
        Route::delete('/{role}', 'destroy')->name('destroy')->middleware('can:delete role');
    });

    // Language Management Routes (always on: translatable fields depend on them)
    Route::prefix('languages')->name('languages.')->controller(LanguageController::class)->group(function () {
        Route::get('/', 'index')->name('index')->middleware('can:view languages');
        Route::get('/create', 'create')->name('create')->middleware('can:create languages');
        Route::post('/', 'store')->name('store')->middleware('can:create languages');
        Route::get('/{language}/edit', 'edit')->name('edit')->middleware('can:edit languages');
        Route::put('/{language}', 'update')->name('update')->middleware('can:edit languages');
        Route::delete('/{language}', 'destroy')->name('destroy')->middleware('can:delete languages');
    });

    if (module_enabled('news')) {
        // News Management Routes
        Route::prefix('news')->name('news.')->controller(NewsController::class)->group(function () {
            Route::get('/', 'index')->name('index')->middleware('can:view news');
            Route::get('/create', 'create')->name('create')->middleware('can:create news');
            Route::post('/', 'store')->name('store')->middleware('can:create news');
            Route::get('/{news}/edit', 'edit')->name('edit')->middleware('can:edit news');
            Route::put('/{news}', 'update')->name('update')->middleware('can:edit news');
            Route::delete('/{news}', 'destroy')->name('destroy')->middleware('can:delete news');
            Route::patch('/{news}/activate', 'activate')->name('activate')->middleware('can:activate news');
            Route::patch('/{news}/deactivate', 'deactivate')->name('deactivate')->middleware('can:deactivate news');
        });
    }

    if (module_enabled('committee')) {
        Route::prefix('committee')->name('committee.')->controller(CommitteeController::class)->group(function () {
            Route::get('/', 'index')->name('index')->middleware('can:view committee');
            Route::get('/create', 'create')->name('create')->middleware('can:create committee');
            Route::post('/', 'store')->name('store')->middleware('can:create committee');
            Route::get('/{member}/edit', 'edit')->name('edit')->middleware('can:edit committee');
            Route::put('/{member}', 'update')->name('update')->middleware('can:edit committee');
            Route::delete('/{member}', 'destroy')->name('destroy')->middleware('can:delete committee');
            Route::patch('/{member}/activate', 'activate')->name('activate')->middleware('can:activate committee');
            Route::patch('/{member}/deactivate', 'deactivate')->name('deactivate')->middleware('can:deactivate committee');
        });
    }

    if (module_enabled('programmes')) {
        Route::prefix('programmes')->name('programmes.')->controller(ProgrammeController::class)->group(function () {
            Route::get('/', 'index')->name('index')->middleware('can:view programmes');
            Route::get('/create', 'create')->name('create')->middleware('can:create programmes');
            Route::post('/', 'store')->name('store')->middleware('can:create programmes');
            Route::get('/{programme}/edit', 'edit')->name('edit')->middleware('can:edit programmes');
            Route::put('/{programme}', 'update')->name('update')->middleware('can:edit programmes');
            Route::delete('/{programme}', 'destroy')->name('destroy')->middleware('can:delete programmes');
            Route::patch('/{programme}/activate', 'activate')->name('activate')->middleware('can:activate programmes');
            Route::patch('/{programme}/deactivate', 'deactivate')->name('deactivate')->middleware('can:deactivate programmes');
        });
    }

    if (module_enabled('business-profile')) {
        // Business Profile Routes
        Route::prefix('business-profile')->name('business-profile.')->controller(BusinessProfileController::class)->group(function () {
            Route::get('/', 'index')->name('index')->middleware('can:view business profile');
            Route::post('/', 'store')->name('store')->middleware('can:create business profile');
            Route::put('/{id}', 'update')->name('update')->middleware('can:update business profile');
            Route::delete('/{id}', 'destroy')->name('destroy')->middleware('can:delete business profile');
        });
    }

    if (module_enabled('reviews')) {
        // Review Management Routes
        Route::prefix('reviews')->name('reviews.')->controller(ReviewController::class)->group(function () {
            Route::get('/', 'index')->name('index')->middleware('can:view reviews');
            Route::delete('/{review}', 'destroy')->name('destroy')->middleware('can:delete review');
            Route::patch('/{review}/activate', 'activate')->name('activate')->middleware('can:activate review');
            Route::patch('/{review}/deactivate', 'deactivate')->name('deactivate')->middleware('can:deactivate review');
        });
    }

    if (module_enabled('what-we-do')) {
        // What We Do Management Routes
        Route::prefix('what-we-do')->name('what-we-do.')->controller(WhatWeDoController::class)->group(function () {
            Route::get('/', 'index')->name('index')->middleware('can:view what we do');
            Route::get('/create', 'create')->name('create')->middleware('can:create what we do');
            Route::post('/', 'store')->name('store')->middleware('can:create what we do');
            Route::get('/{whatWeDo}', 'show')->name('show')->middleware('can:view what we do');
            Route::get('/{whatWeDo}/edit', 'edit')->name('edit')->middleware('can:edit what we do');
            Route::put('/{whatWeDo}', 'update')->name('update')->middleware('can:edit what we do');
            Route::delete('/{whatWeDo}', 'destroy')->name('destroy')->middleware('can:delete what we do');
            Route::patch('/{whatWeDo}/activate', 'activate')->name('activate')->middleware('can:activate what we do');
            Route::patch('/{whatWeDo}/deactivate', 'deactivate')->name('deactivate')->middleware('can:deactivate what we do');
            Route::post('/{whatWeDo}/images', 'addImages')->name('add-images')->middleware('can:add what we do images');
            Route::delete('/{whatWeDo}/images/{image}', 'deleteImage')->name('delete-image')->middleware('can:delete what we do images');
        });
    }

    if (module_enabled('gallery')) {
        // Gallery Management Routes
        Route::prefix('gallery')->name('gallery.')->controller(GalleryController::class)->group(function () {
            Route::get('/', 'index')->name('index')->middleware('can:view gallery');
            Route::get('/create', 'create')->name('create')->middleware('can:create gallery');
            Route::post('/', 'store')->name('store')->middleware('can:create gallery');
            Route::get('/{gallery}', 'show')->name('show')->middleware('can:view gallery');
            Route::get('/{gallery}/edit', 'edit')->name('edit')->middleware('can:edit gallery');
            Route::put('/{gallery}', 'update')->name('update')->middleware('can:edit gallery');
            Route::delete('/{gallery}', 'destroy')->name('destroy')->middleware('can:delete gallery');
            Route::patch('/{gallery}/activate', 'activate')->name('activate')->middleware('can:activate gallery');
            Route::patch('/{gallery}/deactivate', 'deactivate')->name('deactivate')->middleware('can:deactivate gallery');
            Route::post('/{gallery}/images', 'addImages')->name('add-images')->middleware('can:add gallery images');
            Route::delete('/{gallery}/images/{image}', 'deleteImage')->name('delete-image')->middleware('can:delete gallery images');
        });
    }

    if (module_enabled('slider')) {
        // Slider Management Routes
        Route::prefix('slider')->name('slider.')->controller(SliderController::class)->group(function () {
            Route::get('/', 'index')->name('index')->middleware('can:view slider');
            Route::get('/create', 'create')->name('create')->middleware('can:create slider');
            Route::post('/', 'store')->name('store')->middleware('can:create slider');
            Route::get('/{slider}', 'show')->name('show')->middleware('can:view slider');
            Route::get('/{slider}/edit', 'edit')->name('edit')->middleware('can:edit slider');
            Route::put('/{slider}', 'update')->name('update')->middleware('can:edit slider');
            Route::delete('/{slider}', 'destroy')->name('destroy')->middleware('can:delete slider');
            Route::patch('/{slider}/activate', 'activate')->name('activate')->middleware('can:activate slider');
            Route::patch('/{slider}/deactivate', 'deactivate')->name('deactivate')->middleware('can:deactivate slider');
            Route::post('/reorder', 'reorder')->name('reorder')->middleware('can:edit slider');
        });
    }

    if (module_enabled('videos')) {
        // Video Management Routes
        Route::prefix('videos')->name('videos.')->controller(VideoController::class)->group(function () {
            Route::get('/', 'index')->name('index')->middleware('can:view videos');
            Route::get('/create', 'create')->name('create')->middleware('can:create videos');
            Route::post('/', 'store')->name('store')->middleware('can:create videos');
            Route::get('/{video}/edit', 'edit')->name('edit')->middleware('can:edit videos');
            Route::put('/{video}', 'update')->name('update')->middleware('can:edit videos');
            Route::delete('/{video}', 'destroy')->name('destroy')->middleware('can:delete videos');
            Route::patch('/{video}/activate', 'activate')->name('activate')->middleware('can:activate videos');
            Route::patch('/{video}/deactivate', 'deactivate')->name('deactivate')->middleware('can:deactivate videos');
        });
    }

});

require __DIR__.'/auth.php';
