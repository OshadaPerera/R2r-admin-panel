<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\Programme;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

class ProgrammeController extends Controller
{
    public function index(): JsonResponse
    {
        $locale = Language::requested();

        $programmes = Programme::active()->orderBy('order')->orderBy('id')->get()
            ->map(fn (Programme $programme) => $programme->toLocalizedArray($locale) + [
                'image_url' => $programme->image ? Storage::disk('public')->url($programme->image) : null,
            ]);

        return Response::jsonResponse(true, 'Programmes retrieved successfully', ['programmes' => $programmes]);
    }
}
