<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Withdrawal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WithdrawalController extends Controller
{
    public function index(): View
    {
        $allWithdrawal = Withdrawal::paginate(10);
        // dd($allWithdrawal->toArray());
        return view('admin.withdrawal.index', compact('allWithdrawal'));
    }

    public function pending(): View
    {
        $allPendingWithdrawal = Withdrawal::where('status', 'pending')->paginate(10);
        return view('admin.withdrawal.pending', compact('allPendingWithdrawal'));
    }

    public function approved(): View
    {
        $allApprovedWithdrawal = Withdrawal::where('status', 'approved')->paginate(10);
        return view('admin.withdrawal.approved', compact('allApprovedWithdrawal'));
    }

    /**
     * Approve a withdrawal request
     */
    public function approve(Withdrawal $withdrawal): RedirectResponse
    {
        $withdrawal->update([
            'status' => 'approved',
        ]);



        return redirect()->back()->with([
            'toast' => [
                'type' => 'success',
                'title' => 'Withdrawal Approved',
                'message' => "Withdrawal of KES " . number_format($withdrawal->amount, 2) . " has been approved.",
            ]
        ]);
    }

    /**
     * Reject a withdrawal request
     */
    public function reject(Withdrawal $withdrawal): RedirectResponse
    {
        $withdrawal->update([
            'status' => 'rejected',
        ]);

        return redirect()->back()->with([
            'toast' => [
                'type' => 'error',
                'title' => 'Withdrawal Rejected',
                'message' => "Withdrawal of KES " . number_format($withdrawal->amount, 2) . " has been rejected.",
            ]
        ]);
    }
}
