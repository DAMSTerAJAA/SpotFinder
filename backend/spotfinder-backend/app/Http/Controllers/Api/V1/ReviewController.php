<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreReviewRequest;
use App\Http\Requests\Api\UpdateReviewRequest;
use App\Http\Resources\ReviewResource;
use App\Http\Responses\ApiResponse;
use App\Models\Place;
use App\Models\Review;
use App\Services\ReviewService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function __construct(private readonly ReviewService $reviewService)
    {
    }

    public function store(StoreReviewRequest $request, Place $place): JsonResponse
    {
        $review = $this->reviewService->create($request->user(), $place, $request->validated());

        return ApiResponse::success(new ReviewResource($review), 'Review berhasil dipublikasikan.', 201);
    }

    public function update(UpdateReviewRequest $request, Review $review): JsonResponse
    {
        $this->authorize('update', $review);

        $review = $this->reviewService->update($review, $request->validated());

        return ApiResponse::success(new ReviewResource($review), 'Review berhasil diperbarui.');
    }

    public function destroy(Review $review): JsonResponse
    {
        $this->authorize('delete', $review);

        $this->reviewService->delete($review);

        return ApiResponse::success(null, 'Review berhasil dihapus.');
    }

    public function mine(Request $request): JsonResponse
    {
        $perPage = min(max((int) $request->query('per_page', 10), 1), 50);

        $paginator = Review::query()
            ->where('user_id', $request->user()->id)
            ->with(['place', 'user', 'ratings.aspect', 'points'])
            ->latest()
            ->paginate($perPage);

        return ApiResponse::success(
            ReviewResource::collection($paginator->items())->resolve(),
            'Review milik pengguna.',
            200,
            [
                'page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ]
        );
    }
}
