@extends('layouts.app')

@section('title', 'Transactions - ExSPLicIT')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-white via-green-50/30 to-white">
        <x-navbar />

        <div class="pt-24 pb-16 px-6">
            <div class="max-w-7xl mx-auto">
                <x-bento-card variant="info" class="mb-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-green-900 mb-2">Transactions</h1>
                            <p class="text-gray-600">Manage debt settlements between group members</p>
                        </div>
                    </div>
                </x-bento-card>

                @if(session('success'))
                    @if(session('success') === 'Transaction marked as completed.')
                        <x-alert type="success" class="mb-6">
                            {{ session('success') }}
                            <div class="mt-4">
                                <button onclick="history.back()"
                                    class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors">
                                    Go Back
                                </button>
                            </div>
                        </x-alert>
                    @else
                        <x-alert type="success" class="mb-6">
                            {{ session('success') }}
                        </x-alert>
                    @endif
                @endif

                <x-bento-card variant="info">
                    @if($transactions->count() > 0)
                        <div class="space-y-4">
                            @foreach($transactions as $transaction)
                                <div
                                    class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl hover:bg-gray-100 transition-colors">
                                    <div class="flex items-center gap-4 flex-1">
                                        <div class="w-12 h-12 rounded-2xl bg-blue-100 flex items-center justify-center">
                                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <h3 class="font-semibold text-gray-900">
                                                {{ $transaction->fromUser->name }} owes {{ $transaction->toUser->name }}
                                            </h3>
                                            <p class="text-sm text-gray-600">
                                                For expense: {{ $transaction->expense->title }} •
                                                {{ $transaction->created_at->format('M j, Y') }}
                                            </p>
                                            <div class="flex items-center gap-2 mt-1">
                                                <span class="px-2 py-1 text-xs rounded-full
                                                                        @if($transaction->status === 'pending') bg-yellow-100 text-yellow-800
                                                                        @elseif($transaction->status === 'completed') bg-green-100 text-green-800
                                                                        @else bg-red-100 text-red-800 @endif">
                                                    {{ ucfirst($transaction->status) }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-2xl font-bold text-blue-600">
                                                ₱{{ number_format($transaction->amount, 2) }}</div>
                                        </div>
                                    </div>
                                    <div class="ml-4 flex gap-2">
                                        @if($transaction->status === 'pending' && (Auth::id() === $transaction->from_user_id || Auth::user()->isAdmin()))
                                            <form method="POST" action="{{ route('transactions.complete', $transaction) }}"
                                                class="inline">
                                                @csrf
                                                <x-button variant="success" type="submit" size="sm">
                                                    Complete
                                                </x-button>
                                            </form>
                                            <form method="POST" action="{{ route('transactions.cancel', $transaction) }}"
                                                class="inline">
                                                @csrf
                                                <x-button variant="danger" type="submit" size="sm">
                                                    Cancel
                                                </x-button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6">
                            {{ $transactions->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                            </svg>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">No transactions yet</h3>
                            <p class="text-gray-600 mb-6">Transactions will appear here once expenses are added and split</p>
                        </div>
                    @endif
                </x-bento-card>
            </div>
        </div>
    </div>
@endsection