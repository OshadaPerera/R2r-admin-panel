<?php

namespace App\Http\Controllers;

use App\Models\CommitteeMember;
use App\Models\Language;
use App\Services\MediaService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;

class CommitteeController extends Controller
{
    public function __construct(protected MediaService $mediaService) {}

    public function index(): View
    {
        $members = CommitteeMember::orderBy('order')->orderBy('id')->get();

        return view('committee.index', compact('members'));
    }

    public function create(): View
    {
        return view('committee.form', ['member' => null]);
    }

    public function store(Request $request): JsonResponse
    {
        return $this->save($request, new CommitteeMember);
    }

    public function edit(CommitteeMember $member): View
    {
        return view('committee.form', compact('member'));
    }

    public function update(Request $request, CommitteeMember $member): JsonResponse
    {
        return $this->save($request, $member);
    }

    public function destroy(CommitteeMember $member): JsonResponse
    {
        if ($member->photo) {
            $this->mediaService->delete($member->photo);
        }
        $member->delete();

        return Response::jsonResponse(true, __('Committee member deleted successfully'), ['redirect' => route('committee.index')]);
    }

    public function activate(CommitteeMember $member): JsonResponse
    {
        $member->update(['status' => 'active']);

        return Response::jsonResponse(true, __('Committee member activated successfully'), ['redirect' => route('committee.index')]);
    }

    public function deactivate(CommitteeMember $member): JsonResponse
    {
        $member->update(['status' => 'inactive']);

        return Response::jsonResponse(true, __('Committee member deactivated successfully'), ['redirect' => route('committee.index')]);
    }

    private function save(Request $request, CommitteeMember $member): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            ...Language::rules('role', 'string|max:255'),
            ...Language::rules('bio', 'string|max:2000', false),
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'order' => 'required|integer|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return Response::jsonResponse(false, ucwords($validator->errors()->first()), ['errors' => $validator->errors()], 422);
        }

        $data = $validator->safe()->except('photo');
        $oldPhoto = $member->photo;
        $newPhoto = $request->file('photo');
        $newPhoto = $newPhoto instanceof UploadedFile ? $this->mediaService->processCoverImage($newPhoto, 'committee') : null;

        try {
            $member->fill($data + ($newPhoto ? ['photo' => $newPhoto] : []))->save();
        } catch (\Exception $e) {
            if ($newPhoto) {
                $this->mediaService->delete($newPhoto);
            }

            return Response::jsonResponse(false, ucwords($e->getMessage()), [], 500);
        }

        if ($newPhoto && $oldPhoto) {
            $this->mediaService->delete($oldPhoto);
        }

        return Response::jsonResponse(true, __('Committee member saved successfully'), ['redirect' => route('committee.index')]);
    }
}
