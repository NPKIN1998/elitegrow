<?php

namespace App\Http\Controllers;

use App\Enums\UserTransactionType;
use App\Models\Proxmox;
use App\Models\User;
use App\Models\UserTransaction;
use App\Services\ShortCodeService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TaskController extends Controller
{
    public function __construct(private ShortCodeService $shortcodeService) {}

    public function index(Request $request)
    {

        $user = $request->user();

        $today = Carbon::now()->timezone(config('app.timezone'))->toDateString();

        $investments = Proxmox::where('user_id', $user->id)
            ->where('status', 'active') // Only consider active investments
            ->with('package')
            ->get();

        return view('user.tasks.index', compact(['investments']));
    }

    public function store(Request $request)
    {
        Log::info($request->all());
        $request->validate([
            'investment_id' => 'required|exists:proxmoxes,id',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $user = $request->user();

        // Fetch the investment
        $investment = Proxmox::where('id', $request->investment_id)
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->where('next_payment', '<=', Carbon::now())
            ->with('package')
            ->first();

        if (! $investment) {
            return redirect()->route('task')->with([
                'toast' => [
                    'type' => 'info',
                    'title' => 'Not Due Yet',
                    'message' => 'Your daily reward is not yet available.',
                ],
            ]);
        }

        // Pay the user their task reward
        $this->payMember($user, $investment);

        return redirect()->route('task')->with([
            'toast' => [
                'type' => 'success',
                'title' => 'Earning Successfull',
                'message' => 'Your have earn your daily income!',
            ],
        ]);
    }

    protected function payMember(User $user, Proxmox $investment): void
    {
        $amount = $investment->package->daily_income;
        $shortcode = $this->shortcodeService->generateShortcode(UserTransactionType::TASK_REWARD);

        // Create transaction record
        $transaction = UserTransaction::create([
            'user_id' => $user->id,
            'investment_id' => $investment->id,
            'amount' => $amount,
            'type' => UserTransactionType::TASK_REWARD->value,
            'status' => 'completed',
            'shortcode' => $shortcode,
        ]);

        // Update user balance
        $user->wallet->increment('balance', $amount);

        // Update investment next payment date
        $investment->update([
            'days_paid' => $investment->days_paid + 1,
            'next_payment' => now()->addDays(1),
            'updated_at' => now(),
            'status' => $investment->days_paid + 1 >= $investment->package->days ? 'completed' : $investment->status,
        ]);

        Log::info("Paid {$amount} to user {$user->id} for pa investment {$investment->id}", [
            'transaction_id' => $transaction->id,
            'new_balance' => $user->balance,
        ]);
    }
}
