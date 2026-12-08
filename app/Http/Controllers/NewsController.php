<?php

namespace App\Http\Controllers;

use App\Models\Language;
use App\Models\News;
use App\Services\MediaService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class NewsController extends Controller
{
    public function __construct(protected MediaService $mediaService) {}

    public function index(Request $request): View
    {
        $status = $request->input('status', 'all');

        $news = News::query()
            ->when($status !== 'all', fn ($query) => $query->where('status', $status))
            ->orderByDesc('published_at')
            ->get();

        return view('news.index', compact('news', 'status'));
    }

    public function create(): View
    {
        return view('news.form', ['news' => null]);
    }

    public function store(Request $request): JsonResponse
    {
        return $this->save($request, new News);
    }

    public function edit(News $news): View
    {
        return view('news.form', compact('news'));
    }

    public function update(Request $request, News $news): JsonResponse
    {
        return $this->save($request, $news);
    }

    public function destroy(News $news): JsonResponse
    {
        if ($news->cover_image) {
            $this->mediaService->delete($news->cover_image);
        }
        $news->delete();

        return Response::jsonResponse(true, __('News deleted successfully'), ['redirect' => route('news.index')]);
    }

    public function activate(News $news): JsonResponse
    {
        $news->update(['status' => 'active']);

        return Response::jsonResponse(true, __('News activated successfully'), ['redirect' => route('news.index')]);
    }

    public function deactivate(News $news): JsonResponse
    {
        $news->update(['status' => 'inactive']);

        return Response::jsonResponse(true, __('News deactivated successfully'), ['redirect' => route('news.index')]);
    }

    private function save(Request $request, News $news): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            ...Language::rules('title', 'string|max:255'),
            ...Language::rules('excerpt', 'string|max:1000', false),
            ...Language::rules('content', 'string', false),
            'slug' => ['nullable', 'alpha_dash', 'max:255', Rule::unique('news')->ignore($news->id)],
            'category' => ['nullable', Rule::in(News::CATEGORIES)],
            'featured' => 'boolean',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'published_at' => 'required|date',
            'status' => 'required|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return Response::jsonResponse(false, ucwords($validator->errors()->first()), ['errors' => $validator->errors()], 422);
        }

        $data = $validator->safe()->except('cover_image');
        $oldImage = $news->cover_image;
        $newImage = $request->file('cover_image');
        $newImage = $newImage instanceof UploadedFile ? $this->mediaService->processCoverImage($newImage, 'news') : null;

        try {
            $news->fill($data + ($newImage ? ['cover_image' => $newImage] : []))->save();
        } catch (\Exception $e) {
            if ($newImage) {
                $this->mediaService->delete($newImage);
            }

            return Response::jsonResponse(false, ucwords($e->getMessage()), [], 500);
        }

        if ($newImage && $oldImage) {
            $this->mediaService->delete($oldImage);
        }

        return Response::jsonResponse(true, __('News saved successfully'), ['redirect' => route('news.index')]);
    }
}
