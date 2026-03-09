<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Gift;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\UserTransaction;
use App\Enums\UserTransactionType;
use App\Services\ShortCodeService;
use Illuminate\Support\Facades\Auth;

class GiftController extends Controller
{
    protected $shortcodeService;

    public function __construct(ShortCodeService $shortcodeService)
    {
        $this->shortcodeService = $shortcodeService;
    }

    public function redeem(Request $request)
    {
        $user = Auth::user();

        // Get the gift code from the POST request
        $giftCode = $request->input('gift_code');

        // Find the gift
        $gift = Gift::where('code', $giftCode)->first();

        if (!$gift) {
            return back()->with(['toast' => [
                'type' => 'error',
                'title' => 'Invalid gift code',
                'message' => 'Invalid gift code.',
            ]]);
        }

        // Check if expired
        if (Carbon::now()->gt($gift->expires_at)) {
            return back()->with(['toast' => [
                'type' => 'error',
                'title' => 'Expired gift code',
                'message' => 'This gift code has expired.',
            ]]);
        }

        // Check if already redeemed
        if ($gift->redeemed) {
            return back()->with(['toast' => [
                'type' => 'error',
                'title' => 'Already redeemed',
                'message' => 'This gift code has already been redeemed.',
            ]]);
        }

        // Generate a random reward amount (between 10 and 100)
        $rewardAmount = rand(10, 100);

        // Add the reward to user's wallet
        $user->wallet->increment('balance', $rewardAmount);

        // Record the transaction
        UserTransaction::create([
            'shortcode' => $this->shortcodeService->generateShortcode(UserTransactionType::GIFT_REWARD),
            'type' => UserTransactionType::GIFT_REWARD->value,
            'amount' => $rewardAmount,
            'user_id' => $user->id,
            'status' => 'completed',
        ]);


        // Optional: track how many times this gift was redeemed
        if (!isset($gift->redeemed_count)) {
            $gift->redeemed_count = 0;
        }
        $gift->redeemed_count++;
        $gift->save();

        $message = "Gift code {$giftCode} redeemed successfully! You received KES {$rewardAmount}.";

        return back()->with(['toast' => [
            'type' => 'success',
            'title' => 'Gift Redeemed!',
            'message' => $message,
        ]]);
    }
}
