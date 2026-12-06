<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PlaceDetailResource;
use App\Http\Resources\PlaceSummaryResource;
use App\Http\Resources\ReviewResource;
use App\Http\Responses\ApiResponse;
use App\Models\Place;
use App\Models\Review;
use App\Models\ReviewPoint;
use App\Services\PlaceFilterService;
use App\Services\RatingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PlaceController extends Controller
{
    public function __construct(private readonly RatingService $ratingService)
    {
    }

    public function index(Request $request, PlaceFilterService $filterService): JsonResponse
    {
        $filters = [
            'q' => $request->query('q'),
            'category' => $request->query('category'),
            'price_min' => $request->query('price_min'),
            'price_max' => $request->query('price_max'),
            'facilities' => (array) $request->query('facilities', []),
            'sort' => $request->query('sort'),
        ];

        $perPage = min(max((int) $request->query('per_page', 10), 1), 50);

        $paginator = $filterService->query($filters)->paginate($perPage);

        return ApiResponse::success(
            PlaceSummaryResource::collection($paginator->items())->resolve(),
            'Daftar tempat berhasil diambil.',
            200,
            [
                'page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ]
        );
    }

    public function show(Request $request, Place $place): JsonResponse
    {
        if ($place->status !== Place::STATUS_ACTIVE) {
            return ApiResponse::error('Tempat tidak ditemukan.', [], 404);
        }

        $place->load(['category', 'placeFacilities.facility']);

        $place->aspect_scores = $this->ratingService->aspectScores($place->id);
        $place->review_summary = $this->reviewSummary($place->id);

        // Endpoint ini publik, jadi guard default (web) tidak membaca Bearer token.
        // Gunakan guard sanctum secara eksplisit agar is_favorite benar saat login.
        $user = $request->user('sanctum');
        $place->is_favorite = $user !== null && $place->favorites()->where('user_id', $user->id)->exists();

        return ApiResponse::success(new PlaceDetailResource($place), 'Detail tempat.');
    }

    public function reviews(Request $request, Place $place): JsonResponse
    {
        $perPage = min(max((int) $request->query('per_page', 10), 1), 50);

        $paginator = Review::query()
            ->where('place_id', $place->id)
            ->active()
            ->with(['user', 'ratings.aspect', 'points'])
            ->latest()
            ->paginate($perPage);

        return ApiResponse::success(
            ReviewResource::collection($paginator->items())->resolve(),
            'Daftar review berhasil diambil.',
            200,
            [
                'page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ]
        );
    }

    /**
     * Ringkasan kelebihan/kekurangan dari review aktif (maksimal 5 masing-masing).
     */
    private function reviewSummary(int $placeId): array
    {
        $points = ReviewPoint::query()
            ->join('reviews', 'reviews.id', '=', 'review_points.review_id')
            ->where('reviews.place_id', $placeId)
            ->where('reviews.status', Review::STATUS_ACTIVE)
            ->whereNull('reviews.deleted_at')
            ->select('review_points.type', 'review_points.content')
            ->get();

        return [
            'pros' => $points->where('type', ReviewPoint::TYPE_PRO)->pluck('content')->unique()->take(5)->values(),
            'cons' => $points->where('type', ReviewPoint::TYPE_CON)->pluck('content')->unique()->take(5)->values(),
        ];
    }
}
