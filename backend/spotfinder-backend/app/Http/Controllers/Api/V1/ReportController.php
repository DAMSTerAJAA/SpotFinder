<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreReportRequest;
use App\Http\Responses\ApiResponse;
use App\Models\Report;
use App\Models\Review;
use Illuminate\Http\JsonResponse;

class ReportController extends Controller
{
    public function store(StoreReportRequest $request, Review $review): JsonResponse
    {
        $data = $request->validated();

        $exists = Report::query()
            ->where('review_id', $review->id)
            ->where('reporter_id', $request->user()->id)
            ->exists();

        if ($exists) {
            return ApiResponse::error('Kamu sudah melaporkan review ini.', [], 422);
        }

        $report = Report::create([
            'review_id' => $review->id,
            'reporter_id' => $request->user()->id,
            'reason' => $data['reason'],
            'details' => $data['details'] ?? null,
            'status' => Report::STATUS_OPEN,
        ]);

        return ApiResponse::success(['id' => $report->id], 'Laporan diterima. Terima kasih.', 201);
    }
}
