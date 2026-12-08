<?php

// Per-install module switches, e.g. MODULE_VIDEOS=false in .env.
// Keys match the route prefix and Str::slug() of the permission group in permissions.php.
return [
    'news' => (bool) env('MODULE_NEWS', true),
    'reviews' => (bool) env('MODULE_REVIEWS', true),
    'what-we-do' => (bool) env('MODULE_WHAT_WE_DO', true),
    'gallery' => (bool) env('MODULE_GALLERY', true),
    'slider' => (bool) env('MODULE_SLIDER', true),
    'videos' => (bool) env('MODULE_VIDEOS', true),
    'business-profile' => (bool) env('MODULE_BUSINESS_PROFILE', true),
    // RedeemedToRedeem modules, off unless switched on.
    'committee' => (bool) env('MODULE_COMMITTEE', false),
    'programmes' => (bool) env('MODULE_PROGRAMMES', false),
    'donations' => (bool) env('MODULE_DONATIONS', false), // bank details on the business profile; no permission group
];
