<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $group = $user->getGroup();

        if (!$group) {
            abort(403, 'No group associated.');
        }

        $totalExpenses = $group->expenses()->sum('amount');

        $approvedBoarders = $group->boarders()->where('status', 'approved')->with('user')->get();
        $members = $approvedBoarders->map(fn($b) => $b->user)->push($group->admin);

        $memberCount = $members->count();
        $perMemberShare = $memberCount > 0 ? round($totalExpenses / $memberCount, 2) : 0;

        $balances = $members->map(function ($member) use ($group, $perMemberShare) {
            $paid = $group->expenses()->where('paid_by', $member->id)->sum('amount');
            $received = \App\Models\Transaction::where('group_id', $group->id)
                ->where('to_user_id', $member->id)
                ->where('status', 'completed')
                ->sum('amount');
            $sent = \App\Models\Transaction::where('group_id', $group->id)
                ->where('from_user_id', $member->id)
                ->where('status', 'completed')
                ->sum('amount');

            $balance = ($paid + $received) - ($perMemberShare + $sent);

            return [
                'user' => $member,
                'paid' => $paid,
                'received' => $received,
                'sent' => $sent,
                'share' => $perMemberShare,
                'balance' => $balance,
            ];
        });

        return view('reports.index', compact('group', 'totalExpenses', 'perMemberShare', 'balances'));
    }
}