<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Boarder;
use App\Models\User;

class BoarderController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $group = $user->group;
        $boarders = $group ? $group->boarders()->with('user')->latest()->paginate(10) : collect();

        return view('boarders.index', compact('boarders'));
    }

    public function pending(): View
    {
        $user = Auth::user();
        $group = $user->group;
        $pendingBoarders = $group ? $group->boarders()->where('status', 'pending')->get() : collect();

        return view('boarders.pending', compact('pendingBoarders'));
    }

    public function approve(Boarder $boarder): RedirectResponse
    {
        $user = Auth::user();

        if (!$user->group || $user->group->id !== $boarder->group_id) {
            return back()->withErrors(['error' => 'Unauthorized action.']);
        }

        if ($boarder->status !== 'pending') {
            return back()->withErrors(['error' => 'This boarder has already been processed.']);
        }

        $newUser = User::create([
            'name' => $boarder->name,
            'email' => $boarder->email,
            'password' => $boarder->password,
            'role' => 'boarder',
        ]);

        $boarder->update([
            'status' => 'approved',
            'user_id' => $newUser->id,
            'approved_at' => now(),
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Boarder approved successfully!');
    }

    public function reject(Boarder $boarder): RedirectResponse
    {
        $user = Auth::user();

        if (!$user->group || $user->group->id !== $boarder->group_id) {
            return back()->withErrors(['error' => 'Unauthorized action.']);
        }

        if ($boarder->status !== 'pending') {
            return back()->withErrors(['error' => 'This boarder has already been processed.']);
        }

        $boarder->update(['status' => 'rejected']);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Boarder rejected.');
    }

    public function show(Boarder $boarder): View
    {
        $user = Auth::user();

        if (!$user->group || $user->group->id !== $boarder->group_id) {
            abort(403);
        }

        return view('boarders.show', compact('boarder'));
    }

    public function edit(Boarder $boarder): View
    {
        $user = Auth::user();

        if (!$user->group || $user->group->id !== $boarder->group_id) {
            abort(403);
        }

        return view('boarders.edit', compact('boarder'));
    }

    public function update(Request $request, Boarder $boarder): RedirectResponse
    {
        $user = Auth::user();

        if (!$user->group || $user->group->id !== $boarder->group_id) {
            return back()->withErrors(['error' => 'Unauthorized action.']);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:boarders,email,' . $boarder->id,
        ]);

        $boarder->update($validated);

        if ($boarder->user) {
            $boarder->user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
            ]);
        }

        return redirect()
            ->route('boarders.show', $boarder)
            ->with('success', 'Boarder updated successfully!');
    }

    public function destroy(Boarder $boarder): RedirectResponse
    {
        $user = Auth::user();

        if (!$user->group || $user->group->id !== $boarder->group_id) {
            return back()->withErrors(['error' => 'Unauthorized action.']);
        }

        if ($boarder->user) {
            $boarder->user->delete();
        }

        $boarder->delete();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Boarder removed successfully!');
    }
}