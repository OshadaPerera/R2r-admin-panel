<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Admin UI language, picked from the header switcher and kept in the session. */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->session()->get('locale');
        if (is_string($locale)) {
            app()->setLocale($locale);
        }

        return $next($request);
    }
}
