<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Services\ReviewService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function __construct(private readonly ReviewService $reviewService)
    {
    }

    public function index(Request $request): View
    {
        $query = Review::query()->with(['user', 'place', 'ratings.aspect', 'points'])->withTrashed();

        if ($status = $request->query('status')) {
            if ($status === 'deleted') {
                $query->onlyTrashed();
            } else {
                $query->where('status', $status)->whereNull('deleted_at');
            }
        }

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('comment', 'like', "%{$search}%")
                    ->orWhereHas('place', fn ($p) => $p->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        return view('admin.reviews.index', [
            'reviews' => $query->latest()->paginate(10)->withQueryString(),
            'status' => $status,
            'q' => $search,
        ]);
    }

    public function show(Review $review): View
    {
        $review->load(['user', 'place', 'ratings.aspect', 'points', 'reports.reporter', 'moderator']);

        return view('admin.reviews.show', [
            'review' => $review,
            'logs' => \App\Models\ModerationLog::where('review_id', $review->id)->with('admin')->latest('id')->get(),
        ]);
    }

    public function moderate(Request $request, Review $review): RedirectResponse
    {
        $data = $request->validate([
            'action' => ['required', 'in:hide,restore,delete'],
            'reason' => ['required', 'string', 'min:5', 'max:255'],
        ], [
            'reason.required' => 'Alasan moderasi wajib diisi agar tindakan dapat diaudit.',
            'reason.min' => 'Alasan moderasi minimal 5 karakter.',
        ]);

        $this->reviewService->moderate($review, $request->user(), $data['action'], $data['reason']);

        $message = match ($data['action']) {
            'hide' => 'Review disembunyikan dan tidak lagi dihitung dalam rating publik.',
            'restore' => 'Review dipulihkan dan kembali dihitung dalam rating publik.',
            'delete' => 'Review dihapus (data tetap tersimpan untuk audit).',
        };

        return redirect()->route('admin.reviews.index')->with('status', $message);
    }
}
