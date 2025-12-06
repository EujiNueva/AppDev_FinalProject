@extends('layouts.app')

@section('title', 'Reports - ExSPLicIT')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-white via-green-50/30 to-white">
        <x-navbar />
        <div class="pt-24 pb-16 px-6">
            <div class="max-w-4xl mx-auto">
                <x-bento-card variant="info" class="mb-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-green-900 mb-2">Group Reports</h1>
                            <p class="text-gray-600">Summary for {{ $group->name }}</p>
                        </div>
                        <div>
                            @if(Auth::user()->role === 'admin')
                                <a href="{{ route('dashboard') }}"
                                    class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors">
                                    Go Back to Dashboard
                                </a>
                            @else
                                <a href="{{ route('boarder.dashboard') }}"
                                    class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors">
                                    Go Back to Dashboard
                                </a>
                            @endif
                        </div>
                    </div>
                    <div class="mt-6">
                        <div class="text-lg">Total Expenses: <strong>₱{{ number_format($totalExpenses, 2) }}</strong></div>
                        <div class="text-sm text-gray-600 mt-1">Per member share: ₱{{ number_format($perMemberShare, 2) }}
                        </div>
                    </div>
                </x-bento-card>

                <x-bento-card variant="info">
                    <h2 class="text-green-900 mb-4">Member Balances</h2>
                    <div class="space-y-4">
                        @foreach($balances as $b)
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl">
                                <div>
                                    <div class="font-medium text-gray-900">{{ $b['user']->name }}</div>
                                    <div class="text-sm text-gray-600">Paid: ₱{{ number_format($b['paid'], 2) }} • Received:
                                        ₱{{ number_format($b['received'], 2) }}</div>
                                </div>
                                <div class="text-right">
                                    <div
                                        class="text-lg font-semibold {{ $b['balance'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                        ₱{{ number_format($b['balance'], 2) }}</div>
                                    <div class="text-xs text-gray-500">Balance</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </x-bento-card>
            </div>
        </div>
    </div>
@endsection