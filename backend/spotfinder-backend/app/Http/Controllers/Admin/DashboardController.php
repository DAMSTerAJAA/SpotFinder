<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Place;
use App\Models\Report;
use App\Models\Review;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'activePlaces' => Place::where('status', Place::STATUS_ACTIVE)->count(),
            'inactivePlaces' => Place::where('status', Place::STATUS_INACTIVE)->count(),
            'activeReviews' => Review::active()->count(),
            'hiddenReviews' => Review::hidden()->count(),
            'openReports' => Report::open()->count(),
            'users' => User::where('role', User::ROLE_USER)->count(),
            'recentReviews' => Review::with(['user', 'place'])->latest()->take(5)->get(),
        ]);
    }
}
