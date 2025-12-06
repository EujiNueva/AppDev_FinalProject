<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ExpenseController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $group = $user->getGroup();

        if (!$group) {
            return view('expenses.index', [
                'expenses' => collect(),
                'group' => null,
            ]);
        }

        $expenses = $group->expenses()
            ->with('payer')
            ->latest()
            ->paginate(15);

        return view('expenses.index', compact('expenses', 'group'));
    }

    public function create(): View
    {
        $user = Auth::user();
        $group = $user->getGroup();

        if (!$group) {
            abort(403, 'You must be part of a group to create expenses.');
        }

        $members = $group->boarders()
            ->where('status', 'approved')
            ->with('user')
            ->get()
            ->map(fn($boarder) => $boarder->user)
            ->prepend($user);

        return view('expenses.create', compact('group', 'members'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $group = $user->getGroup();

        if (!$group) {
            return back()->withErrors(['error' => 'You must be part of a group.']);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'amount' => 'required|numeric|min:0.01',
            'expense_date' => 'required|date',
            'split_type' => 'required|in:equal,custom',
            'paid_by' => 'required|exists:users,id',
        ]);

        DB::beginTransaction();

        try {
            $expense = Expense::create([
                'title' => $validated['title'],
                'description' => $validated['description'],
                'amount' => $validated['amount'],
                'expense_date' => $validated['expense_date'],
                'split_type' => $validated['split_type'],
                'paid_by' => $validated['paid_by'],
                'group_id' => $group->id,
            ]);

            if ($validated['split_type'] === 'equal') {
                $this->createEqualSplitTransactions($expense, $group);
            }

            DB::commit();

            return redirect()
                ->route('expenses.show', $expense)
                ->with('success', 'Expense created successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->withErrors(['error' => 'Failed to create expense. Please try again.']);
        }
    }

    public function show(Expense $expense): View
    {
        $user = Auth::user();
        $group = $user->getGroup();

        if (!$group || $group->id !== $expense->group_id) {
            abort(403);
        }

        $expense->load(['payer', 'transactions.fromUser', 'transactions.toUser']);

        return view('expenses.show', compact('expense'));
    }

    public function edit(Expense $expense): View
    {
        $user = Auth::user();
        $group = $user->getGroup();

        if (!$group || $group->id !== $expense->group_id) {
            abort(403);
        }
        $members = $group->boarders()
            ->where('status', 'approved')
            ->with('user')
            ->get()
            ->map(fn($boarder) => $boarder->user)
            ->prepend($user);

        return view('expenses.edit', compact('expense', 'group', 'members'));
    }

    public function update(Request $request, Expense $expense): RedirectResponse
    {
        $user = Auth::user();
        $group = $user->getGroup();

        if (!$group || $group->id !== $expense->group_id) {
            return back()->withErrors(['error' => 'Unauthorized action.']);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'amount' => 'required|numeric|min:0.01',
            'expense_date' => 'required|date',
        ]);

        $expense->update($validated);

        return redirect()
            ->route('expenses.show', $expense)
            ->with('success', 'Expense updated successfully!');
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        $user = Auth::user();
        $group = $user->getGroup();

        if (!$group || $group->id !== $expense->group_id) {
            return back()->withErrors(['error' => 'Unauthorized action.']);
        }

        $expense->delete();

        return redirect()
            ->route('expenses.index')
            ->with('success', 'Expense deleted successfully!');
    }

    private function createEqualSplitTransactions(Expense $expense, $group): void
    {
        $members = $group->boarders()
            ->where('status', 'approved')
            ->with('user')
            ->get()
            ->map(fn($boarder) => $boarder->user)
            ->push($group->admin);

        $memberCount = $members->count();
        $shareAmount = round($expense->amount / $memberCount, 2);

        foreach ($members as $member) {
            if ($member->id !== $expense->paid_by) {
                Transaction::create([
                    'expense_id' => $expense->id,
                    'from_user_id' => $member->id,
                    'to_user_id' => $expense->paid_by,
                    'group_id' => $group->id,
                    'amount' => $shareAmount,
                    'status' => 'pending',
                ]);
            }
        }
    }
}