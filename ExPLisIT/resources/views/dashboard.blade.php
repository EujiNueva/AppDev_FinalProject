@extends('layouts.app')

@section('title', 'Dashboard - ExSPLicIT')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-white via-green-50/30 to-white">
        <x-navbar />

        <div class="pt-24 pb-16 px-6">
            <div class="max-w-7xl mx-auto">
                <!-- Header -->
                <x-bento-card variant="info" class="mb-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-green-900 mb-2">Admin Dashboard</h1>
                            <p class="text-gray-600">Welcome back! Manage your group, boarders, and expenses.</p>
                        </div>
                        <x-button href="{{ route('transactions.index') }}">
                            View Transactions
                        </x-button>
                    </div>
                </x-bento-card>

                <!-- Stats Grid -->
                <div class="grid md:grid-cols-4 gap-6 mb-8">
                    <x-bento-card variant="metric" hover>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-green-600 mb-1">{{ number_format($totalExpenses, 2) }}</div>
                            <div class="text-gray-600 text-sm">Total Expenses</div>
                        </div>
                    </x-bento-card>

                    <x-bento-card variant="metric" hover>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-green-600 mb-1">{{ $approvedBoarders->count() + 1 }}</div>
                            <div class="text-gray-600 text-sm">Group Members</div>
                        </div>
                    </x-bento-card>

                    <x-bento-card variant="metric" hover>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-green-600 mb-1">
                                {{ $approvedBoarders->count() > 0 ? number_format($totalExpenses / ($approvedBoarders->count() + 1), 2) : '0.00' }}
                            </div>
                            <div class="text-gray-600 text-sm">Average per Person</div>
                        </div>
                    </x-bento-card>

                    <x-bento-card variant="metric" hover>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-green-600 mb-1">{{ $recentExpenses->count() }}</div>
                            <div class="text-gray-600 text-sm">Recent Activities</div>
                        </div>
                    </x-bento-card>
                </div>

                <!-- Pending Boarder Approvals -->
                <x-bento-card variant="info" class="mb-8" id="pending-boarders-section">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-green-900">Pending Boarder Approvals</h2>
                        <button onclick="refreshPendingBoarders()"
                            class="text-green-600 hover:text-green-700 text-sm font-medium">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                                </path>
                            </svg>
                            Refresh
                        </button>
                    </div>
                    <div id="pending-boarders-content">
                        @if($pendingBoarders->count() > 0)
                            <div class="space-y-4">
                                @foreach($pendingBoarders as $boarder)
                                    <div
                                        class="flex items-center justify-between p-4 bg-yellow-50 border border-yellow-200 rounded-2xl">
                                        <div class="flex items-center gap-4">
                                            <div class="w-10 h-10 rounded-2xl bg-yellow-100 flex items-center justify-center">
                                                <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                    </path>
                                                </svg>
                                            </div>
                                            <div>
                                                <div class="font-medium text-gray-900">{{ $boarder->name }}</div>
                                                <div class="text-sm text-gray-600">{{ $boarder->email }} • Applied
                                                    {{ $boarder->created_at->format('M j, Y') }}</div>
                                            </div>
                                        </div>
                                        <div class="flex gap-2">
                                            <form method="POST" action="{{ route('boarder.approve', $boarder) }}" class="inline">
                                                @csrf
                                                <x-button type="submit" variant="secondary"
                                                    class="bg-green-600 hover:bg-green-700 text-white">
                                                    Approve
                                                </x-button>
                                            </form>
                                            <form method="POST" action="{{ route('boarder.reject', $boarder) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <x-button type="submit" variant="secondary"
                                                    class="bg-red-600 hover:bg-red-700 text-white">
                                                    Reject
                                                </x-button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8 text-gray-500">
                                <svg class="w-12 h-12 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p>No pending boarder approvals.</p>
                            </div>
                        @endif
                    </div>
                </x-bento-card>

                <!-- Active Boarders -->
                <x-bento-card variant="info" class="mb-8">
                    <h2 class="text-green-900 mb-6">Active Boarders</h2>
                    @if($approvedBoarders->count() > 0)
                        <div class="grid md:grid-cols-3 gap-4">
                            @foreach($approvedBoarders as $boarder)
                                <div class="p-4 bg-green-50 border border-green-200 rounded-2xl">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="w-8 h-8 rounded-xl bg-green-100 flex items-center justify-center">
                                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="font-medium text-gray-900">{{ $boarder->name }}</div>
                                            <div class="text-sm text-gray-600">{{ $boarder->email }}</div>
                                        </div>
                                    </div>
                                    <div class="text-sm text-gray-600">Joined
                                        {{ $boarder->approved_at ? $boarder->approved_at->format('M j, Y') : $boarder->created_at->format('M j, Y') }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <svg class="w-12 h-12 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                            <p>No approved boarders yet.</p>
                        </div>
                    @endif
                </x-bento-card>

                <!-- Recent Transactions -->
                <x-bento-card variant="info" class="mb-8">
                    <h2 class="text-green-900 mb-6">Recent Transactions</h2>
                    @if($recentExpenses->count() > 0)
                        <div class="space-y-4">
                            @foreach($recentExpenses as $expense)
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-2xl bg-green-100 flex items-center justify-center">
                                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="font-medium text-gray-900">{{ $expense->description }}</div>
                                            <div class="text-sm text-gray-600">by {{ $expense->payer->name }} •
                                                {{ $expense->created_at->diffForHumans() }}</div>
                                        </div>
                                    </div>
                                    <div class="text-lg font-semibold text-green-600">{{ number_format($expense->amount, 2) }}</div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <svg class="w-12 h-12 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                </path>
                            </svg>
                            <p>No recent transactions.</p>
                        </div>
                    @endif
                </x-bento-card>

                <!-- Quick Actions -->
                <div class="grid md:grid-cols-2 gap-6">
                    <x-bento-card variant="interactive" hover>
                        <div class="text-center">
                            <div class="w-16 h-16 rounded-2xl bg-green-100 flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                            </div>
                            <h3 class="text-gray-900 mb-2">Add New Expense</h3>
                            <p class="text-gray-600 mb-4">Record a new shared expense for the group.</p>
                        <x-button variant="secondary" class="w-full" href="{{ route('expenses.create') }}">
                            Add Expense
                        </x-button>
                        </div>
                    </x-bento-card>

                    <x-bento-card variant="interactive" hover>
                        <div class="text-center">
                            <div class="w-16 h-16 rounded-2xl bg-green-100 flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                                    </path>
                                </svg>
                            </div>
                            <h3 class="text-gray-900 mb-2">View Reports</h3>
                            <p class="text-gray-600 mb-4">See detailed expense reports and analytics.</p>
                            <x-button variant="secondary" class="w-full">
                                View Reports
                            </x-button>
                        </div>
                    </x-bento-card>
                </div>
            </div>
        </div>
    </div>
@endsection