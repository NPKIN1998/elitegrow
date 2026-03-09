<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\View\View;
use App\Models\WealthFund;
use Illuminate\Http\Request;
use App\Models\UserTransaction;
use App\Enums\UserTransactionType;
use App\Services\ShortCodeService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    protected $shortcodeService;

    public function __construct(ShortCodeService $shortcodeService)
    {
        $this->shortcodeService = $shortcodeService;
    }

    public function index(): View
    {
        // Run auto payment each time the dashboard loads
        $this->autoPayUsers();
        $user = Auth::user();
        $now = Carbon::now();
        // Total income from referral_bonus and task_reward
        $totalIncome = $user->transactions()
            ->whereIn('type', ['upline_bonus', 'task_reward', 'gift_reward'])
            ->sum('amount');

        // Safely compute today's income (returns 0 if no transactions exist)
        $todayIncome = $user->transactions()
            ->whereIn('type', ['referral_bonus', 'task_reward'])
            ->whereDate('created_at', today()) // today() uses Carbon
            ->sum('amount');

        // Pass everything to the view
        return view('user.dashboard', [
            'showModal' => true,
            'totalIncome' => $totalIncome,
            'todayIncome' => $todayIncome,
        ]);
    }

    protected function autoPayUsers()
    {
        $today = Carbon::today();

        $funds = WealthFund::where('status', 'active')
            ->whereDate('next_payment', '<=', $today)
            ->get();

        $totalPaid = 0;
        $totalUsers = 0;

        foreach ($funds as $fund) {
            DB::transaction(function () use ($fund, $today, &$totalPaid, &$totalUsers) {
                $user = $fund->user;

                if (!$user || !$user->wallet) {
                    Log::warning("Skipping fund ID {$fund->id}: missing wallet or user.");
                    return;
                }

                // Stop paying if past end date
                if ($today->greaterThan($fund->end_date)) {
                    $fund->update(['status' => 'completed']);
                    Log::info("WealthFund ID {$fund->id} completed.");
                    return;
                }

                // Calculate daily earning
                $package = $fund->wealthFundPackage;
                $dailyReturn = $fund->return / $package->days;

                // Credit user
                $user->wallet->increment('balance', $dailyReturn);
                // $user->wallet->increment('earnings', $dailyReturn);

                // Record transaction
                UserTransaction::create([
                    'shortcode' => $this->shortcodeService->generateShortcode(UserTransactionType::WEALTH_FUND),
                    'type' => UserTransactionType::WEALTH_FUND->value,
                    'amount' => $dailyReturn,
                    'user_id' => $user->id,
                    'status' => 'completed',
                ]);

                // Update investment
                $fund->increment('days_paid');
                $fund->update(['next_payment' => $today->copy()->addDay()]);

                $totalPaid += $dailyReturn;
                $totalUsers++;

                Log::info("Paid user {$user->id} Ksh {$dailyReturn} for WealthFund {$fund->id}");
            });
        }

        // Log summary
        Log::info("Auto payment summary: {$totalUsers} users paid, total Ksh {$totalPaid}");
    }
}
