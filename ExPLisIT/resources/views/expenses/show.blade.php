@extends('layouts.app')

@section('title', $expense->title . ' - ExSPLicIT')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-white via-green-50/30 to-white">
        <x-navbar />

        <div class="pt-24 pb-16 px-6">
            <div class="max-w-4xl mx-auto">
                @if(session('success'))
                    <x-alert type="success" class="mb-6">
                        {{ session('success') }}
                        <div class="mt-4">
                            <x-button
                                href="{{ Auth::user()->role === 'admin' ? route('dashboard') : route('boarder.dashboard') }}">
                                Go Back to Dashboard
                            </x-button>
                        </div>
                    </x-alert>
                @endif

                <x-bento-card variant="info" class="mb-6">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h1 class="text-green-900 mb-2">{{ $expense->title }}</h1>
                            <p class="text-gray-600 mb-4">{{ $expense->description }}</p>
                            <div class="flex flex-wrap gap-4 text-sm">
                                <div class="flex items-center gap-2">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                    <span class="text-gray-700">{{ $expense->expense_date->format('F j, Y') }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    <span class="text-gray-700">Paid by {{ $expense->payer->name }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                        </path>
                                    </svg>
                                    <span class="text-gray-700">{{ ucfirst($expense->split_type) }} split</span>
                                </div>
                            </div>
                        </div>
                        <div class="text-right ml-6">
                            <div class="text-4xl font-bold text-green-600">₱{{ number_format($expense->amount, 2) }}</div>
                            <div class="text-sm text-gray-500 mt-1">Total amount</div>
                        </div>
                    </div>

                    <div class="flex gap-3 mt-6 pt-6 border-t border-gray-100">
                        <x-button variant="secondary" href="{{ route('expenses.edit', $expense) }}">
                            Edit
                        </x-button>
                        <x-button variant="ghost" href="{{ route('expenses.index') }}">
                            Back to List
                        </x-button>
                        <form method="POST" action="{{ route('expenses.destroy', $expense) }}" class="ml-auto"
                            onsubmit="return confirm('Are you sure you want to delete this expense?')">
                            @csrf
                            @method('DELETE')
                            <x-button type="submit" variant="secondary" class="bg-red-100 text-red-700 hover:bg-red-200">
                                Delete
                            </x-button>
                        </form>
                    </div>
                </x-bento-card>

                @if($expense->transactions->count() > 0)
                    <x-bento-card variant="info">
                        <h2 class="text-green-900 mb-6">Split Details</h2>
                        <div class="space-y-3">
                            @foreach($expense->transactions as $transaction)
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                                            <span class="text-green-700 font-semibold text-sm">
                                                {{ substr($transaction->fromUser->name, 0, 2) }}
                                            </span>
                                        </div>
                                        <div>
                                            <div class="font-medium text-gray-900">{{ $transaction->fromUser->name }}</div>
                                            <div class="text-sm text-gray-600">owes {{ $transaction->toUser->name }}</div>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <div class="text-lg font-semibold text-gray-900">
                                            ₱{{ number_format($transaction->amount, 2) }}</div>
                                        <span
                                            class="px-3 py-1 rounded-full text-xs font-medium {{ $transaction->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                            {{ ucfirst($transaction->status) }}
                                        </span>

                                        @if(Auth::check() && Auth::id() === $transaction->from_user_id && $transaction->status === 'pending')
                                            <form method="POST" action="{{ route('transactions.complete', $transaction) }}"
                                                class="inline ml-3">
                                                @csrf
                                                <x-button type="submit" variant="secondary"
                                                    class="bg-green-600 hover:bg-green-700 text-white">
                                                    Mark Paid
                                                </x-button>
                                            </form>
                                        @endif

                                        @if(Auth::check() && (Auth::id() === $transaction->from_user_id || Auth::user()->role === 'admin') && $transaction->status !== 'completed')
                                            <form method="POST" action="{{ route('transactions.cancel', $transaction) }}"
                                                class="inline ml-2">
                                                @csrf
                                                <x-button type="submit" variant="secondary"
                                                    class="bg-red-600 hover:bg-red-700 text-white">
                                                    Cancel
                                                </x-button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </x-bento-card>
                @endif
            </div>
        </div>
    </div>
@endsection