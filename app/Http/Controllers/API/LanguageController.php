<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Language;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Response;

class LanguageController extends Controller
{
    public function index(): JsonResponse
    {
        return Response::jsonResponse(true, 'Languages retrieved successfully', [
            'languages' => Language::active()->get(['name', 'native_name', 'code', 'is_default']),
        ]);
    }
}
