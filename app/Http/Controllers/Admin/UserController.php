<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\View\View;
use App\Http\Controllers\Controller;

class UserController extends Controller
{
    public function index(): View
    {

        $allUser = User::paginate(10);
        // dd($allUser->toArray());
        return view('admin.users.index', compact('allUser'));
    }

    public function show(User $user): View
    {
        // Eager load related models
        $user->load(['wallet', 'transactions', 'downlines', 'upline']);
        // dd($user->toArray());
        return view('admin.users.show', compact('user'));
    }

    public function active(): View
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();
        $weekStart = Carbon::now()->startOfWeek();
        $weekEnd = Carbon::now()->endOfWeek();

        // Stats
        $activeToday = User::where('status', 'active')
            ->whereDate('updated_at', $today)
            ->count();

        $activeYesterday = User::where('status', 'active')
            ->whereDate('updated_at', $yesterday)
            ->count();

        $activeThisWeek = User::where('status', 'active')
            ->whereBetween('updated_at', [$weekStart, $weekEnd])
            ->count();

        $totalActive = User::where('status', 'active')->count();

        // Paginated list
        $activeUsers = User::where('status', 'active')
            ->orderByDesc('updated_at')
            ->paginate(10);

        return view('admin.users.active', compact(
            'activeUsers',
            'activeToday',
            'activeYesterday',
            'activeThisWeek',
            'totalActive'
        ));
    }

    public function dormant(): View
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();
        $weekStart = Carbon::now()->startOfWeek();
        $weekEnd = Carbon::now()->endOfWeek();

        // Stats
        $joinedToday = User::where('status', 'inactive')
            ->whereDate('created_at', $today)
            ->count();

        $joinedYesterday = User::where('status', 'inactive')
            ->whereDate('created_at', $yesterday)
            ->count();

        $joinedThisWeek = User::where('status', 'inactive')
            ->whereBetween('created_at', [$weekStart, $weekEnd])
            ->count();

        $totalDormant = User::where('status', 'inactive')->count();

        // Paginated list
        $dormantUsers = User::where('status', 'inactive')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('admin.users.dormant', compact(
            'dormantUsers',
            'joinedToday',
            'joinedYesterday',
            'joinedThisWeek',
            'totalDormant'
        ));
    }
}
