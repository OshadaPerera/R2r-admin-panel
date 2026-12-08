<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\AlbumImage;
use App\Models\Language;
use App\Services\AlbumService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;

class GalleryController extends Controller
{
    protected AlbumService $albumService;

    public function __construct(AlbumService $albumService)
    {
        $this->albumService = $albumService;
    }

    /**
     * Display a listing of Gallery albums
     */
    public function index(Request $request): View
    {
        $status = $request->input('status', 'all');
        $albums = $this->albumService->getAlbumsByType('gallery', $status);

        return view('gallery.index', compact('albums', 'status'));
    }

    /**
     * Show the form for creating a new album
     */
    public function create(): View
    {
        return view('gallery.create');
    }

    /**
     * Store a newly created album
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            ...Language::rules('title', 'string|max:255'),
            ...Language::rules('description', 'string', false),
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 5MB max
            'status' => 'required|in:active,inactive',
        ]);

        if ($validator->fails()) {
            Log::warning('Gallery album validation failed', [
                'errors' => $validator->errors()->toArray(),
            ]);

            return Response::jsonResponse(false, ucwords($validator->errors()->first()), ['errors' => $validator->errors()], 422);
        }

        try {
            $album = $this->albumService->createAlbum(
                $request->only(['title', 'description', 'status']),
                'gallery',
                $request->file('cover_image')
            );

            return Response::jsonResponse(true, __('Album created successfully'), [
                'redirect' => route('gallery.show', $album),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to create gallery album', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->except('cover_image'),
            ]);

            return Response::jsonResponse(false, ucwords($e->getMessage()), [], 500);
        }
    }

    /**
     * Display the specified album
     */
    public function show(Album $gallery): View
    {
        $album = $this->albumService->getAlbumWithImages($gallery->id);

        return view('gallery.show', compact('album'));
    }

    /**
     * Show the form for editing the specified album
     */
    public function edit(Album $gallery): View
    {
        return view('gallery.edit', ['album' => $gallery]);
    }

    /**
     * Update the specified album
     */
    public function update(Request $request, Album $gallery): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            ...Language::rules('title', 'string|max:255'),
            ...Language::rules('description', 'string', false),
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 5MB max
            'status' => 'required|in:active,inactive',
        ]);

        if ($validator->fails()) {
            Log::warning('Gallery album update validation failed', [
                'album_id' => $gallery->id,
                'errors' => $validator->errors()->toArray(),
            ]);

            return Response::jsonResponse(false, ucwords($validator->errors()->first()), ['errors' => $validator->errors()], 422);
        }

        try {
            $this->albumService->updateAlbum(
                $gallery,
                $request->only(['title', 'description', 'status']),
                $request->file('cover_image')
            );

            return Response::jsonResponse(true, __('Album updated successfully'), [
                'redirect' => route('gallery.show', $gallery),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update gallery album', [
                'album_id' => $gallery->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->except('cover_image'),
            ]);

            return Response::jsonResponse(false, ucwords($e->getMessage()), [], 500);
        }
    }

    /**
     * Remove the specified album
     */
    public function destroy(Album $gallery): JsonResponse
    {
        try {
            $this->albumService->deleteAlbum($gallery);

            return Response::jsonResponse(true, __('Album deleted successfully'), ['redirect' => route('gallery.index')]);
        } catch (\Exception $e) {
            return Response::jsonResponse(false, ucwords($e->getMessage()), [], 500);
        }
    }

    /**
     * Activate an album
     */
    public function activate(Album $gallery): JsonResponse
    {
        try {
            $this->albumService->updateStatus($gallery, 'active');

            return Response::jsonResponse(true, __('Album activated successfully'), ['redirect' => route('gallery.index')]);
        } catch (\Exception $e) {
            return Response::jsonResponse(false, ucwords($e->getMessage()), [], 500);
        }
    }

    /**
     * Deactivate an album
     */
    public function deactivate(Album $gallery): JsonResponse
    {
        try {
            $this->albumService->updateStatus($gallery, 'inactive');

            return Response::jsonResponse(true, __('Album deactivated successfully'), ['redirect' => route('gallery.index')]);
        } catch (\Exception $e) {
            return Response::jsonResponse(false, ucwords($e->getMessage()), [], 500);
        }
    }

    /**
     * Add images to an album
     */
    public function addImages(Request $request, Album $gallery): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 5MB max per image
        ]);

        if ($validator->fails()) {
            Log::warning('Gallery add images validation failed', [
                'album_id' => $gallery->id,
                'errors' => $validator->errors()->toArray(),
            ]);

            return Response::jsonResponse(false, ucwords($validator->errors()->first()), ['errors' => $validator->errors()], 422);
        }

        try {
            $this->albumService->addImagesToAlbum($gallery, $request->file('images'));

            return Response::jsonResponse(true, __('Images added successfully'), ['redirect' => route('gallery.show', $gallery)]);
        } catch (\Exception $e) {
            Log::error('Failed to add images to gallery album', [
                'album_id' => $gallery->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return Response::jsonResponse(false, ucwords($e->getMessage()), [], 500);
        }
    }

    /**
     * Delete a single image
     */
    public function deleteImage(Album $gallery, AlbumImage $image): JsonResponse
    {
        try {
            if ($image->album_id !== $gallery->id) {
                return Response::jsonResponse(false, __('Image does not belong to this album'), [], 403);
            }

            $this->albumService->deleteImage($image);

            return Response::jsonResponse(true, __('Image deleted successfully'), ['redirect' => route('gallery.show', $gallery)]);
        } catch (\Exception $e) {
            return Response::jsonResponse(false, ucwords($e->getMessage()), [], 500);
        }
    }
}
