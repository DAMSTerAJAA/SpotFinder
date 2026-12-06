<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query()->withCount(['reviews', 'favorites']);

        if ($search = $request->query('q')) {
            $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
        }

        return view('admin.users.index', [
            'users' => $query->orderBy('name')->paginate(15)->withQueryString(),
            'q' => $search,
            'currentUserId' => $request->user()->id,
        ]);
    }

    public function toggleBlock(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['user' => 'Kamu tidak dapat memblokir akun sendiri.']);
        }

        if ($user->isBlocked()) {
            $user->update(['is_blocked' => false, 'blocked_at' => null]);
            $message = "Akun {$user->name} diaktifkan kembali.";
        } else {
            $user->update(['is_blocked' => true, 'blocked_at' => now()]);
            $user->tokens()->delete(); // cabut semua token Android
            $message = "Akun {$user->name} diblokir dan semua sesi API dicabut.";
        }

        return redirect()->route('admin.users.index')->with('status', $message);
    }
}
