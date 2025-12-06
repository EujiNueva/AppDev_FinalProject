<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Group;

class GroupController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $groups = $user->groups;

        return view('groups.index', compact('groups'));
    }

    public function create(): View
    {
        return view('groups.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:groups',
            'description' => 'nullable|string|max:1000',
            'limit' => 'required|integer|min:1|max:50',
        ]);

        $user = Auth::user();
        $groupCode = strtoupper(substr(md5(uniqid(rand(), true)), 0, 8));

        Group::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'limit' => $validated['limit'],
            'group_code' => $groupCode,
            'admin_id' => $user->id,
        ]);

        return redirect()
            ->route('groups.index')
            ->with('success', 'Group created successfully!');
    }

    public function show(Group $group): View
    {
        $user = Auth::user();

        if ($group->admin_id !== $user->id) {
            abort(403);
        }

        $group->load(['boarders.user', 'expenses.payer']);

        $stats = [
            'total_members' => $group->boarders()->where('status', 'approved')->count() + 1,
            'pending_members' => $group->boarders()->where('status', 'pending')->count(),
            'total_expenses' => $group->expenses()->sum('amount'),
            'expense_count' => $group->expenses()->count(),
        ];

        return view('groups.show', compact('group', 'stats'));
    }

    public function edit(Group $group): View
    {
        $user = Auth::user();

        if ($group->admin_id !== $user->id) {
            abort(403);
        }

        return view('groups.edit', compact('group'));
    }

    public function update(Request $request, Group $group): RedirectResponse
    {
        $user = Auth::user();

        if ($group->admin_id !== $user->id) {
            return back()->withErrors(['error' => 'Unauthorized action.']);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:groups,name,' . $group->id,
            'description' => 'nullable|string|max:1000',
            'limit' => 'required|integer|min:1|max:50',
        ]);

        $currentMembers = $group->boarders()->where('status', 'approved')->count() + 1;

        if ($validated['limit'] < $currentMembers) {
            return back()
                ->withInput()
                ->withErrors(['limit' => "Cannot set limit below current member count ({$currentMembers})."]);
        }

        $group->update($validated);

        return redirect()
            ->route('groups.show', $group)
            ->with('success', 'Group updated successfully!');
    }

    public function destroy(Group $group): RedirectResponse
    {
        $user = Auth::user();

        if ($group->admin_id !== $user->id) {
            return back()->withErrors(['error' => 'Unauthorized action.']);
        }

        $group->delete();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Group deleted successfully!');
    }
}