<?php

namespace App\Providers;

use App\Models\BusinessProfile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Share business profile data with all views
        // Composer, not share(): querying in boot() crashes every artisan command when the DB isn't ready.
        View::composer('*', function ($view) {
            $view->with('businessProfile', once(
                fn () => Schema::hasTable('business_profile') ? BusinessProfile::first() : null
            ));
        });

        // Drop permission groups of disabled modules, so the seeder and role screens skip them.
        /** @var array<string, list<string>> $permissionGroups */
        $permissionGroups = config('custom.permissions', []);
        $groups = collect($permissionGroups);
        [$enabled, $disabled] = $groups->partition(fn ($permissions, $group) => module_enabled(Str::slug($group)));
        config(['custom.permissions' => $enabled->all()]);
        $disabledPermissions = $disabled->flatten()->all();

        Gate::before(function ($user, $ability) use ($disabledPermissions) {
            if (in_array($ability, $disabledPermissions, true)) {
                return false; // denied even for Super Admin, so menus and dashboard hide the module
            }

            if ($user->hasRole('Super Admin')) {
                return true;
            }

            return $user->checkPermissionTo($ability) ?: null;
        });

        // Register the jsonResponse macro
        Response::macro('jsonResponse', function ($success, $message, $data = [], $statusCode = 200) {
            return response()->json([
                'success' => $success,
                'message' => $message,
                'data' => $data,
            ], $statusCode);
        });

    }
}
