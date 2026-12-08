<?php

namespace App\Http\Controllers;

use App\Models\Language;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;

class LanguageController extends Controller
{
    public function index(): View
    {
        $languages = Language::orderBy('sort_order')->get();

        return view('languages.index', compact('languages'));
    }

    public function create(): View
    {
        return view('languages.form', ['language' => null]);
    }

    public function store(Request $request): JsonResponse
    {
        // The code is the JSON key of every translation, so it is only set on create.
        return $this->save($request, new Language, ['code' => 'required|alpha_dash|max:10|unique:languages,code']);
    }

    public function edit(Language $language): View
    {
        return view('languages.form', compact('language'));
    }

    public function update(Request $request, Language $language): JsonResponse
    {
        return $this->save($request, $language);
    }

    public function destroy(Language $language): JsonResponse
    {
        if ($language->is_default) {
            return Response::jsonResponse(false, __('The default language cannot be deleted'), [], 422);
        }

        $language->delete();

        return Response::jsonResponse(true, __('Language deleted successfully'), ['redirect' => route('languages.index')]);
    }

    /** @param  array<string, string>  $extraRules */
    private function save(Request $request, Language $language, array $extraRules = []): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'native_name' => 'nullable|string|max:100',
            'status' => 'required|in:active,inactive',
            'sort_order' => 'nullable|integer|min:0',
            'is_default' => 'nullable|boolean',
            ...$extraRules,
        ]);

        if ($validator->fails()) {
            return Response::jsonResponse(false, ucwords($validator->errors()->first()), ['errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();
        $data['is_default'] = $request->boolean('is_default');
        $data['sort_order'] ??= 0;

        if ($language->is_default && ! $data['is_default']) {
            return Response::jsonResponse(false, __('Set another language as default instead'), [], 422);
        }
        if ($data['is_default'] && $data['status'] !== 'active') {
            return Response::jsonResponse(false, __('The default language must be active'), [], 422);
        }

        DB::transaction(function () use ($language, $data) {
            if ($data['is_default']) {
                Language::where('is_default', true)->update(['is_default' => false]);
            }
            $language->fill($data)->save();
        });

        return Response::jsonResponse(true, __('Language saved successfully'), ['redirect' => route('languages.index')]);
    }
}
