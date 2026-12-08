<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\CommitteeMember;
use App\Models\Language;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

class CommitteeController extends Controller
{
    public function index(): JsonResponse
    {
        $locale = Language::requested();

        $members = CommitteeMember::active()->orderBy('order')->orderBy('id')->get()
            ->map(fn (CommitteeMember $member) => $member->toLocalizedArray($locale) + [
                'photo_url' => $member->photo ? Storage::disk('public')->url($member->photo) : null,
            ]);

        return Response::jsonResponse(true, 'Committee retrieved successfully', ['members' => $members]);
    }
}
