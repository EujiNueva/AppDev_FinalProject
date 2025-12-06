<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Group;
use App\Models\Boarder;

class PageController extends Controller
{
    public function home(): View
    {
        return view('home');
    }

    public function registerGroup(): View
    {
        return view('register-group');
    }

    public function registerGroupSubmit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'groupName' => 'required|string|max:255|unique:groups,name',
            'groupLimit' => 'required|integer|min:1|max:50',
            'password' => 'required|string|min:8',
            'confirmPassword' => 'required|string|same:password',
        ]);

        $groupCode = strtoupper(substr(md5(uniqid(rand(), true)), 0, 8));
        $email = strtolower(str_replace(' ', '', $validated['groupName'])) . '_admin@explicit.local';

        $admin = User::create([
            'name' => $validated['groupName'] . ' Admin',
            'email' => $email,
            'password' => Hash::make($validated['password']),
            'role' => 'admin',
        ]);

        $group = Group::create([
            'name' => $validated['groupName'],
            'limit' => $validated['groupLimit'],
            'group_code' => $groupCode,
            'admin_id' => $admin->id,
        ]);

        // Redirect to success page showing group code instead of login page
        return redirect()->route('group.created', $group);
    }

    public function registerBoarder(): View
    {
        return view('register-boarder');
    }

    public function registerBoarderSubmit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:boarders,email',
            'group_code' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $group = Group::where('group_code', strtoupper($validated['group_code']))->first();

        if (!$group) {
            return back()
                ->withInput()
                ->withErrors(['group_code' => 'Invalid group code.']);
        }

        $approvedCount = $group->boarders()->where('status', 'approved')->count();
        if ($approvedCount >= $group->limit) {
            return back()
                ->withInput()
                ->withErrors(['group_code' => 'This group has reached its member limit.']);
        }

        Boarder::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'group_id' => $group->id,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('pending.approval')
            ->with('success', 'Registration submitted! Please wait for admin approval.');
    }

    public function adminLogin(): View
    {
        return view('admin-login');
    }

    public function adminLoginSubmit(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            if (Auth::user()->isAdmin()) {
                $request->session()->regenerate();
                return redirect()->route('dashboard');
            }

            Auth::logout();
            return back()->withErrors(['email' => 'Access denied. Admin credentials required.']);
        }

        return back()->withErrors(['email' => 'Invalid credentials.']);
    }

    public function boarderLogin(): View
    {
        return view('boarder-login');
    }

    public function boarderLoginSubmit(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            if (Auth::user()->isBoarder()) {
                $request->session()->regenerate();
                return redirect()->route('boarder.dashboard');
            }

            Auth::logout();
            return back()->withErrors(['email' => 'Access denied. Boarder credentials required.']);
        }

        return back()->withErrors(['email' => 'Invalid credentials.']);
    }

    public function dashboard(): View
    {
        $user = Auth::user();

        // Check if user is admin
        if (!$user || $user->role !== 'admin') {
            abort(403, 'This action is unauthorized.');
        }

        $group = $user->group;

        if (!$group) {
            return view('dashboard', [
                'user' => $user,
                'group' => null,
                'pendingBoarders' => collect(),
                'approvedBoarders' => collect(),
                'totalExpenses' => 0,
                'recentExpenses' => collect(),
            ]);
        }

        return view('dashboard', [
            'user' => $user,
            'group' => $group,
            'pendingBoarders' => $group->boarders()->where('status', 'pending')->get(),
            'approvedBoarders' => $group->boarders()->where('status', 'approved')->get(),
            'totalExpenses' => $group->expenses()->sum('amount'),
            'recentExpenses' => $group->expenses()->with('payer')->latest()->take(5)->get(),
        ]);
    }

    public function boarderDashboard(): View
    {
        $user = Auth::user();

        // Check if user is a boarder
        if (!$user || $user->role !== 'boarder') {
            abort(403, 'This action is unauthorized.');
        }

        $boarder = $user->boarder;
        $group = $boarder ? $boarder->group : null;

        $myExpenses = $group ? $group->expenses()->where('paid_by', $user->id)->latest()->take(5)->get() : collect();

        return view('boarder-dashboard', [
            'user' => $user,
            'boarder' => $boarder,
            'group' => $group,
            'myRecentExpenses' => $myExpenses,
            'myTotalExpenses' => $myExpenses->sum('amount'),
            'myBalance' => $this->calculateBalance($user, $group),
            'myTransactionsCount' => $group ? $this->getTransactionCount($user, $group) : 0,
            'rentAmount' => 5000,
            'currentRentPaid' => false,
            'nextRentPaid' => false,
        ]);
    }

    public function pendingApproval(): View
    {
        return view('pending-approval');
    }

    public function groupCreated(Group $group): View
    {
        return view('group-created', compact('group'));
    }

    private function calculateBalance(User $user, ?Group $group): float
    {
        if (!$group) {
            return 0.0;
        }

        // Total amount user paid for expenses
        $paid = $group->expenses()->where('paid_by', $user->id)->sum('amount');
        
        // Total expenses in group
        $totalExpenses = $group->expenses()->sum('amount');
        
        // Number of approved members + admin
        $memberCount = $group->boarders()->where('status', 'approved')->count() + 1;
        
        // User's fair share
        $share = $memberCount > 0 ? $totalExpenses / $memberCount : 0;
        
        // Calculate balance: what user paid + what user received - user's share - what user sent
        $balance = $paid - $share;
        
        return $balance;
    }

    private function getTransactionCount(User $user, Group $group): int
    {
        // Count transactions where user is either sender or receiver
        // For now, return count of expenses user participated in
        $expenseIds = $group->expenses()->pluck('id');
        return \App\Models\Transaction::whereIn('expense_id', $expenseIds)
            ->where(function ($query) use ($user) {
                $query->where('from_user_id', $user->id)
                      ->orWhere('to_user_id', $user->id);
            })
            ->count();
    }
}