<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeamController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        // Level 1 Downlines (direct referrals)
        $level1Downline = $user->downlines()
            ->select('id', 'username', 'phone', 'status', 'created_at')
            ->orderBy('created_at', 'desc')
            ->paginate(10, ['*'], 'level1_page'); // custom page query param

        // Level 2 Downlines (referrals of your referrals)
        $level2Downline = User::whereIn('referredBy', $user->downlines->pluck('username'))
            ->select('id', 'username', 'phone', 'status', 'created_at')
            ->orderBy('created_at', 'desc')
            ->paginate(10, ['*'], 'level2_page');

        return view('user.downline.index', compact('level1Downline', 'level2Downline'));
    }
}
