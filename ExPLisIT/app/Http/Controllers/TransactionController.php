<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $group = $user->group;

        if (!$group) {
            abort(403, 'You must be part of a group to view transactions.');
        }

        $transactions = $group->transactions()
            ->with(['expense', 'fromUser', 'toUser'])
            ->latest()
            ->paginate(15);

        return view('transactions.index', compact('transactions', 'group'));
    }
    /**
     * Mark a transaction as completed.
     */
    public function complete(Transaction $transaction): RedirectResponse
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('home')->withErrors(['error' => 'Please login first.']);
        }

        // Only the payer (from_user) should mark it as completed or admin
        if ($user->id !== $transaction->from_user_id && $user->role !== 'admin') {
            abort(403, 'This action is unauthorized.');
        }

        $transaction->markAsCompleted();

        return back()->with('success', 'Transaction marked as completed.');
    }

    /**
     * Cancel a transaction (mark cancelled).
     */
    public function cancel(Transaction $transaction): RedirectResponse
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('home')->withErrors(['error' => 'Please login first.']);
        }

        // Allow the payer or admin to cancel
        if ($user->id !== $transaction->from_user_id && $user->role !== 'admin') {
            abort(403, 'This action is unauthorized.');
        }

        $transaction->update([
            'status' => 'cancelled',
        ]);

        return back()->with('success', 'Transaction cancelled.');
    }
}