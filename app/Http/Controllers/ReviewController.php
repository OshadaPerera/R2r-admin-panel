<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {

        // Get the status filter from the request
        $status = $request->input('status', 'all');

        // Query reviews based on the status filter
        $reviews = Review::when($status !== 'all', function ($query) use ($status) {
            return $query->where('status', $status);
        })->get();

        return view('reviews.index', compact('reviews', 'status'));
    }

    public function destroy(Review $review): JsonResponse
    {

        $review->delete();

        return Response::jsonResponse(true, __('Review deleted successfully'), ['redirect' => route('reviews.index')]);
    }

    public function activate(Review $review): JsonResponse
    {

        $review->update(['status' => 'active']);

        return Response::jsonResponse(true, __('Review activated successfully'), ['redirect' => route('reviews.index')]);
    }

    public function deactivate(Review $review): JsonResponse
    {

        $review->update(['status' => 'inactive']);

        return Response::jsonResponse(true, __('Review deactivated successfully'), ['redirect' => route('reviews.index')]);
    }
}
