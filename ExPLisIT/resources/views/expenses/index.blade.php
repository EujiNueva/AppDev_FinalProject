@extends('layouts.app')

@section('title', 'Expenses - ExSPLicIT')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-white via-green-50/30 to-white">
        <x-navbar />

        <div class="pt-24 pb-16 px-6">
            <div class="max-w-7xl mx-auto">
                <x-bento-card variant="info" class="mb-8">
                    <div class="flex items-center justify-between">
                        <x-button variant="ghost"
                            href="{{ Auth::user()->role === 'admin' ? route('dashboard') : route('boarder.dashboard') }}">
                            ← Back to Dashboard
                        </x-button>
                        <div class="text-center flex-1">
                            <h1 class="text-green-900 mb-2">Expenses</h1>
                            <p class="text-gray-600">Manage all group expenses</p>
                        </div>
                        <x-button href="{{ route('expenses.create') }}">
                            Add Expense
                        </x-button>
                    </div>
                </x-bento-card>

                @if(session('success'))
                    <x-alert type="success" class="mb-6">
                        {{ session('success') }}
                    </x-alert>
                @endif

                <x-bento-card variant="info">
                    @if($expenses->count() > 0)
                        <div class="space-y-4">
                            @foreach($expenses as $expense)
                                <div
                                    class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl hover:bg-gray-100 transition-colors">
                                    <div class="flex items-center gap-4 flex-1">
                                        <div class="w-12 h-12 rounded-2xl bg-green-100 flex items-center justify-center">
                                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                                </path>
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <h3 class="font-semibold text-gray-900">{{ $expense->title }}</h3>
                                            <p class="text-sm text-gray-600">
                                                Paid by {{ $expense->payer->name }} • {{ $expense->expense_date->format('M j, Y') }}
                                            </p>
                                            @if($expense->description)
                                                <p class="text-sm text-gray-500 mt-1">{{ Str::limit($expense->description, 60) }}</p>
                                            @endif
                                        </div>
                                        <div class="text-right">
                                            <div class="text-2xl font-bold text-green-600">₱{{ number_format($expense->amount, 2) }}
                                            </div>
                                            <div class="text-xs text-gray-500">{{ ucfirst($expense->split_type) }} split</div>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <x-button variant="ghost" href="{{ route('expenses.show', $expense) }}">
                                            View
                                        </x-button>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6">
                            {{ $expenses->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                </path>
                            </svg>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">No expenses yet</h3>
                            <p class="text-gray-600 mb-6">Get started by adding your first expense</p>
                            <x-button href="{{ route('expenses.create') }}">
                                Add First Expense
                            </x-button>
                        </div>
                    @endif
                </x-bento-card>
            </div>
        </div>
    </div>
@endsection