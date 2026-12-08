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
        $locale = Language::requested();

        $news = News::active()->orderByDesc('published_at')->get()
            ->map(fn (News $item) => $this->present($item, $locale));

        return Response::jsonResponse(true, 'News retrieved successfully', ['news' => $news]);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        // {id} is the numeric id or the slug.
        $news = News::active()->where(fn ($query) => $query->where('slug', $id)->orWhere('id', $id))->first();

        if (! $news) {
            return Response::jsonResponse(false, 'News not found', ['error' => 'No active news found with the given ID or slug'], 404);
        }

        $locale = Language::requested();

        return Response::jsonResponse(true, 'News retrieved successfully', ['news' => $this->present($news, $locale)]);
    }

    /** @return array<string, mixed> */
    private function present(News $news, string $locale): array
    {
        return $news->toLocalizedArray($locale) + [
            'cover_image_url' => $news->cover_image ? Storage::disk('public')->url($news->cover_image) : null,
        ];
    }
}
