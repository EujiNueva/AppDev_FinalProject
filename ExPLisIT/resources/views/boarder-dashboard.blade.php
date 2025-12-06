@extends('layouts.app')

@section('title', 'Boarder Dashboard - ExSPLicIT')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-white via-green-50/30 to-white">
        <x-navbar />

        <div class="pt-24 pb-16 px-6">
            <div class="max-w-7xl mx-auto">
                <!-- Header -->
                <x-bento-card variant="info" class="mb-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-green-900 mb-2">My Dashboard</h1>
                            <p class="text-gray-600">Welcome back! Here's your expense overview.</p>
                        </div>
                        <x-button href="{{ route('expenses.create') }}">
                            Add Expense
                        </x-button>
                    </div>
                </x-bento-card>

                <!-- Personal Stats -->
                <div class="grid md:grid-cols-3 gap-6 mb-8">
                    <x-bento-card variant="metric" hover>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-green-600 mb-1">{{ number_format($myTotalExpenses, 2) }}
                            </div>
                            <div class="text-gray-600 text-sm">My Total Expenses</div>
                        </div>
                    </x-bento-card>

                    <x-bento-card variant="metric" hover>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-blue-600 mb-1">{{ number_format($myBalance, 2) }}</div>
                            <div class="text-gray-600 text-sm">My Balance</div>
                        </div>
                    </x-bento-card>

                    <x-bento-card variant="metric" hover>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-purple-600 mb-1">{{ $myTransactionsCount }}</div>
                            <div class="text-gray-600 text-sm">My Transactions</div>
                        </div>
                    </x-bento-card>
                </div>

                <!-- Rent Status -->
                <x-bento-card variant="info" class="mb-8">
                    <h2 class="text-green-900 mb-6">Rent Status</h2>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div
                            class="p-6 {{ $currentRentPaid ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200' }} rounded-2xl">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-semibold text-gray-900">{{ now()->format('F Y') }}</h3>
                                <span
                                    class="px-3 py-1 {{ $currentRentPaid ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }} rounded-full text-sm font-medium">{{ $currentRentPaid ? 'Paid' : 'Unpaid' }}</span>
                            </div>
                            <div class="text-3xl font-bold {{ $currentRentPaid ? 'text-green-600' : 'text-red-600' }} mb-2">
                                {{ number_format($rentAmount, 2) }}</div>
                            <div class="text-gray-600">Due: 1st of each month</div>
                        </div>

                        <div
                            class="p-6 {{ $nextRentPaid ? 'bg-green-50 border border-green-200' : 'bg-yellow-50 border border-yellow-200' }} rounded-2xl">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-semibold text-gray-900">{{ now()->addMonth()->format('F Y') }}</h3>
                                <span
                                    class="px-3 py-1 {{ $nextRentPaid ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }} rounded-full text-sm font-medium">{{ $nextRentPaid ? 'Paid' : 'Pending' }}</span>
                            </div>
                            <div class="text-3xl font-bold {{ $nextRentPaid ? 'text-green-600' : 'text-yellow-600' }} mb-2">
                                {{ number_format($rentAmount, 2) }}</div>
                            <div class="text-gray-600">Due: {{ now()->addMonth()->format('M j, Y') }}</div>
                        </div>
                    </div>
                </x-bento-card>

                <!-- My Recent Expenses -->
                <x-bento-card variant="info" class="mb-8">
                    <h2 class="text-green-900 mb-6">My Recent Expenses</h2>
                    @if($myRecentExpenses->count() > 0)
                        <div class="space-y-4">
                            @foreach($myRecentExpenses as $expense)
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
                                            <div class="text-sm text-gray-600">{{ $expense->created_at->diffForHumans() }} •
                                                {{ $expense->split_type === 'equal' ? 'Split equally' : 'Custom split' }}</div>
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
                            <p>No expenses yet.</p>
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
                            <p class="text-gray-600 mb-4">Record a new shared expense.</p>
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
                            <h3 class="text-gray-900 mb-2">View My Reports</h3>
                            <p class="text-gray-600 mb-4">See your personal expense reports.</p>
                            <x-button variant="secondary" class="w-full" href="{{ route('reports.index') }}">
                                View Reports
                            </x-button>
                        </div>
                    </x-bento-card>
                </div>
            </div>
        </div>
    </div>
@endsection