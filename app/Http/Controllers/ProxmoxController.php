<?php

namespace App\Http\Controllers;

use App\Models\User;

use Illuminate\View\View;
use App\Models\ProxmoxPackage;
use App\Models\UserTransaction;
use App\Enums\UserTransactionType;
use App\Services\ShortCodeService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreProxmoxRequest;
use App\Models\Proxmox;

class ProxmoxController extends Controller
{
    protected $shortcodeService;

    public function __construct(ShortCodeService $shortcodeService)
    {
        $this->shortcodeService = $shortcodeService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $packages = ProxmoxPackage::all();

        // dd($packages->toArray());
        return view('user.investmodel.proxmox-plans', compact('packages'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProxmoxRequest $request)
    {
        // dd($request->toArray());
        $package = ProxmoxPackage::findOrFail($request->package_id);
        $user = Auth::user();

        $userCountry = $user->country;
        $userBalance = $user->wallet->balance;

        $userCountry = $user->country ?? config('currency.default_country'); // fallback to default
        $rates = config('currency.rates');

        // Get user’s currency info or fallback
        $currency = $rates[$userCountry] ?? [
            'symbol' => config('currency.default_symbol'),
            'rate' => 1,
        ];

        // Calculate needed amount
        $needed = $package->promox_package_capital - $userBalance;
        $neededConverted = $needed * $currency['rate'];
        $formattedAmount = number_format($neededConverted, 2);


        // Redirect with localized message
        if ($userBalance < $package->promox_package_capital) {
            return redirect()->back()->with([
                'toast' => [
                    'type' => 'error',
                    'title' => 'Application Failed',
                    'message' => "Insufficient balance. You need an additional {$currency['symbol']} {$formattedAmount} to apply for the {$package->package_name} package.",
                ],
            ]);
        }

        // Deduct investment cost
        $user->wallet->decrement('balance', $package->promox_package_capital);
        $user->wallet->increment('investments', $package->promox_package_capital);

        $user->update(['status' => 'active']);

        // Create investment
        $market = Proxmox::create([
            'user_id' => $user->id,
            'proxmox_package_id' => $package->id,
            'status' => 'active',
            'capital' => $package->promox_package_capital,
            'days_paid' => 0,
            'next_payment' => now()->addDays(1),
            'date' => now(),
            'end_date' => now()->addDays($package->days),
            'return' => $package->promox_total_returns,
        ]);


        UserTransaction::create([
            'shortcode' => $this->shortcodeService->generateShortcode(UserTransactionType::PROXMOX_PLAN),
            'type' => UserTransactionType::PROXMOX_PLAN->value,
            'amount' =>  $package->promox_package_capital,
            'user_id' => $user->id,
            'status' => 'completed',
        ]);

        // Handle referral bonuses (Level 1 and Level 2)
        if ($user->invitedBy !== 'system') {
            $level1 = User::where('usercode', $user->invitedBy)->first();

            if ($level1 && $level1->wallet) {
                // Level 1 bonus (10%)
                $bonusLevel1 = ($package->package_capital * 10) / 100;

                $level1->wallet->increment('balance', $bonusLevel1);
                $level1->wallet->increment('referal_earnings', $bonusLevel1);

                UserTransaction::create([
                    'shortcode' => $this->shortcodeService->generateShortcode(UserTransactionType::UPLINE_BONUS),
                    'type' => UserTransactionType::UPLINE_BONUS->value,
                    'amount' => $bonusLevel1,
                    'user_id' => $level1->id,
                    'status' => 'completed',
                ]);

                Log::info("Level 1 bonus of {$bonusLevel1} credited to User ID: {$level1->id} from {$user->id}");

                // Level 2 bonus (3%)
                if ($level1->invitedBy && $level1->invitedBy !== 'system') {
                    $level2 = User::where('usercode', $level1->invitedBy)->first();

                    if ($level2 && $level2->wallet) {
                        $bonusLevel2 = ($package->package_capital * 3) / 100;

                        $level2->wallet->increment('balance', $bonusLevel2);
                        $level2->wallet->increment('referal_earnings', $bonusLevel2);

                        UserTransaction::create([
                            'shortcode' => $this->shortcodeService->generateShortcode(UserTransactionType::UPLINE_BONUS),
                            'type' => UserTransactionType::UPLINE_BONUS->value,
                            'amount' => $bonusLevel2,
                            'user_id' => $level2->id,
                            'status' => 'completed',
                        ]);

                        Log::info("Level 2 bonus of {$bonusLevel2} credited to User ID: {$level2->id} from {$user->id}");
                    }
                }
            }
        }

        $message = "You have successfully applied for the {$package->promox_package_name} package!";

        return redirect()->route('proxmox.purchase')->with([
            'toast' => [
                'type' => 'success',
                'title' => 'Application Successful',
                'message' => $message,
            ],
        ]);
    }
}
