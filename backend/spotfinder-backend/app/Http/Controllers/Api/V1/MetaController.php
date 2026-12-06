<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Responses\ApiResponse;
use App\Models\Category;
use App\Models\Facility;
use App\Models\RatingAspect;
use Illuminate\Http\JsonResponse;

class MetaController extends Controller
{
    public function categories(): JsonResponse
    {
        $categories = Category::query()->orderBy('name')->get(['id', 'name', 'slug', 'description']);

        return ApiResponse::success($categories, 'Daftar kategori.');
    }

    public function facilities(): JsonResponse
    {
        $facilities = Facility::query()->orderBy('name')->get(['id', 'name', 'slug', 'icon']);

        return ApiResponse::success($facilities, 'Daftar fasilitas.');
    }

    public function aspects(): JsonResponse
    {
        $aspects = RatingAspect::query()
            ->active()
            ->orderBy('sort_order')
            ->get(['key', 'name', 'description']);

        return ApiResponse::success($aspects, 'Daftar aspek rating.');
    }
}
