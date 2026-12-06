<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PlaceSummaryResource;
use App\Http\Responses\ApiResponse;
use App\Models\Favorite;
use App\Models\Place;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = min(max((int) $request->query('per_page', 10), 1), 50);

        $paginator = Favorite::query()
            ->where('user_id', $request->user()->id)
            ->with(['place.category', 'place.placeFacilities.facility'])
            ->latest()
            ->paginate($perPage);

        $places = $paginator->getCollection()->pluck('place')->filter();

        return ApiResponse::success(
            PlaceSummaryResource::collection($places)->resolve(),
            'Daftar favorit.',
            200,
            [
                'page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ]
        );
    }

    public function store(Request $request, Place $place): JsonResponse
    {
        $favorite = Favorite::firstOrCreate([
            'user_id' => $request->user()->id,
            'place_id' => $place->id,
        ]);

        return ApiResponse::success(
            ['place_id' => $place->id, 'is_favorite' => true],
            $favorite->wasRecentlyCreated ? 'Tempat ditambahkan ke favorit.' : 'Tempat sudah ada di favorit.',
            $favorite->wasRecentlyCreated ? 201 : 200
        );
    }

    public function destroy(Request $request, Place $place): JsonResponse
    {
        Favorite::query()
            ->where('user_id', $request->user()->id)
            ->where('place_id', $place->id)
            ->delete();

        return ApiResponse::success(['place_id' => $place->id, 'is_favorite' => false], 'Tempat dihapus dari favorit.');
    }
}
