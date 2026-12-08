<?php

namespace App\Http\Controllers;

use App\Models\Language;
use App\Models\Programme;
use App\Services\MediaService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ProgrammeController extends Controller
{
    public function __construct(protected MediaService $mediaService) {}

    public function index(): View
    {
        $programmes = Programme::orderBy('order')->orderBy('id')->get();

        return view('programmes.index', compact('programmes'));
    }

    public function create(): View
    {
        return view('programmes.form', ['programme' => null]);
    }

    public function store(Request $request): JsonResponse
    {
        return $this->save($request, new Programme);
    }

    public function edit(Programme $programme): View
    {
        return view('programmes.form', compact('programme'));
    }

    public function update(Request $request, Programme $programme): JsonResponse
    {
        return $this->save($request, $programme);
    }

    public function destroy(Programme $programme): JsonResponse
    {
        if ($programme->image) {
            $this->mediaService->delete($programme->image);
        }
        $programme->delete();

        return Response::jsonResponse(true, __('Programme deleted successfully'), ['redirect' => route('programmes.index')]);
    }

    public function activate(Programme $programme): JsonResponse
    {
        $programme->update(['status' => 'active']);

        return Response::jsonResponse(true, __('Programme activated successfully'), ['redirect' => route('programmes.index')]);
    }

    public function deactivate(Programme $programme): JsonResponse
    {
        $programme->update(['status' => 'inactive']);

        return Response::jsonResponse(true, __('Programme deactivated successfully'), ['redirect' => route('programmes.index')]);
    }

    private function save(Request $request, Programme $programme): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'slug' => ['required', 'alpha_dash', 'max:100', Rule::unique('programmes')->ignore($programme->id)],
            ...Language::rules('title', 'string|max:255'),
            ...Language::rules('description', 'string|max:2000', false),
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'order' => 'required|integer|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return Response::jsonResponse(false, ucwords($validator->errors()->first()), ['errors' => $validator->errors()], 422);
        }

        $data = $validator->safe()->except('image');
        $oldImage = $programme->image;
        $newImage = $request->file('image');
        $newImage = $newImage instanceof UploadedFile ? $this->mediaService->processCoverImage($newImage, 'programmes') : null;

        try {
            $programme->fill($data + ($newImage ? ['image' => $newImage] : []))->save();
        } catch (\Exception $e) {
            if ($newImage) {
                $this->mediaService->delete($newImage);
            }

            return Response::jsonResponse(false, ucwords($e->getMessage()), [], 500);
        }

        if ($newImage && $oldImage) {
            $this->mediaService->delete($oldImage);
        }

        return Response::jsonResponse(true, __('Programme saved successfully'), ['redirect' => route('programmes.index')]);
    }
}
