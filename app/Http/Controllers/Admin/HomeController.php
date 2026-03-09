<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\Gift;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Deposit;
use App\Models\Proxmox;
use Illuminate\View\View;
use App\Models\Withdrawal;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index(): View
    {
        // ✅ Eager load wallets to avoid collection wallet errors
        $allUsers = User::count();

        // ✅ User counts
        $inactiveUser = User::where('status', 'inactive')->count();
        $activeUser = User::where('status', 'active')->count();

        // ✅ Wallet totals
        $totalBalance = Wallet::sum('balance');
        $totalDeposit = Wallet::sum('deposits');
        $totalCashout = Wallet::sum('cashouts');

        // ✅ All Proxmox capital
        $allProxmoxPlan = Proxmox::sum('capital');

        // ✅ Daily stats
        $today = Carbon::today();

        $todaysDeposit = Deposit::whereDate('created_at', $today)->sum('amount');
        $todaysWithdrawals = Withdrawal::whereDate('created_at', $today)->sum('amount');

        // ---- User Chart Data (Last 7 Days) ----
        $userDays = collect(range(6, 0))->map(fn($i) => now()->subDays($i)->format('Y-m-d'));
        $userChart = [
            'labels' => $userDays->map(fn($day) => Carbon::parse($day)->format('M d')),
            'total' => $userDays->map(fn($day) => User::whereDate('created_at', '<=', $day)->count()),
            'active' => $userDays->map(fn($day) => User::where('status', 'active')->whereDate('created_at', '<=', $day)->count()),
            'inactive' => $userDays->map(fn($day) => User::where('status', 'inactive')->whereDate('created_at', '<=', $day)->count()),
        ];


        return view('admin.index', compact(
            'allUsers',
            'inactiveUser',
            'activeUser',
            'totalDeposit',
            'totalCashout',
            'totalBalance',
            'allProxmoxPlan',
            'today',
            'todaysDeposit',
            'todaysWithdrawals',
            'userChart',
        ));
    }

    public function generateGiftCode()
    {
        // Generate a unique code (8 uppercase alphanumeric chars)
        $code = strtoupper(Str::random(8));

        // Create the gift record
        Gift::create([
            'code' => $code,
            'created_by' => Auth::id(),
            'expires_at' => now()->addMinutes(5), // expires in 5 minutes
            'redeemed' => false,
        ]);

        $message = "🎁 Gift code {$code} generated successfully! Valid for 5 minutes.";

        return back()->with([
            'gift_code' => $code,
            'toast' => [
                'type' => 'success',
                'title' => 'Gift code generated successfully!',
                'message' => $message,
            ],
        ]);
    }
}
