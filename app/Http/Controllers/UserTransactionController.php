<?php

namespace App\Http\Controllers;

use App\Models\UserTransaction;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserTransactionController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();

        // Use Eloquent instead of the query builder
        $query = UserTransaction::where('user_id', $user->id);

        // Apply your existing filter and sorting logic
        $this->applyFilters($query, $request);
        $this->applySorting($query, $request);

        // Paginate results
        $transactions = $query->paginate(10);

        return view('user.transaction.index', compact('transactions'));
    }

    protected function applyFilters($query, Request $request)
    {
        if (!$request->has('filter')) return;

        switch ($request->filter) {
            case 'deposits':
                $query->where('type', 'deposit');
                break;
            case 'withdrawals':
                $query->where('type', 'cashout');
                break;
            case 'referral':
                $query->where('type', 'referral_bonus');
                break;
            case 'task':
                $query->where('type',  'task_reward');
                break;
            case 'job':
                $query->where('type', 'job');
                break;
        }
    }

    protected function applySorting($query, Request $request)
    {
        if (!$request->has('sort')) {
            $query->latest();
            return;
        }

        switch ($request->sort) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'amount_high':
                $query->orderBy('amount', 'desc');
                break;
            case 'amount_low':
                $query->orderBy('amount', 'asc');
                break;
            default:
                $query->latest();
                break;
        }
    }
}
