<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\News;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    /** ?lang=si picks the language; missing translations fall back to the default language. */
    public function index(Request $request): JsonResponse
    {
        $locale = $request->string('lang')->toString() ?: Language::defaultCode();

        $news = News::active()->orderByDesc('published_at')->get()
            ->map(fn (News $item) => $this->present($item, $locale));

        return Response::jsonResponse(true, 'News retrieved successfully', ['news' => $news]);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $news = News::active()->find($id);

        if (! $news) {
            return Response::jsonResponse(false, 'News not found', ['error' => 'No active news found with the given ID'], 404);
        }

        $locale = $request->string('lang')->toString() ?: Language::defaultCode();

        return Response::jsonResponse(true, 'News retrieved successfully', ['news' => $this->present($news, $locale)]);
    }

    /** @return array<string, mixed> */
    private function present(News $news, string $locale): array
    {
        return $news->toLocalizedArray($locale) + [
            'cover_image_url' => $news->cover_image ? Storage::url($news->cover_image) : null,
        ];
    }
}
