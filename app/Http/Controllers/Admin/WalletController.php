<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class WalletController extends Controller
{

    public function addBalance(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        $wallet = $user->wallet;
        $wallet->increment('balance', $validated['amount']);
        $wallet->increment('deposits', $validated['amount']);

        $message = "Balance added successfully. {$validated['amount']}";

        return back()->with([
            'toast' => [
                'type' => 'success',
                'title' => 'Application Successful',
                'message' => $message,
            ]
        ]);
    }
}
