@extends('layouts.app')

@section('title', 'Pending Approval - ExSPLicIT')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-white via-green-50/30 to-white flex items-center justify-center p-6">
    <div class="w-full max-w-md animate-slide-left">
        <x-bento-card variant="info" class="text-center">
            <div class="w-16 h-16 rounded-2xl bg-yellow-100 flex items-center justify-center mx-auto mb-6">
                <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>

            <h2 class="text-gray-900 mb-3">Registration Pending</h2>
            <p class="text-gray-600 mb-6">
                Your registration request has been submitted and is pending approval from the group administrator.
                You'll receive access once your request is approved.
            </p>

            <div class="space-y-4">
                <x-button onclick="window.location.href='{{ route('home') }}'" class="w-full">
                    Back to Home
                </x-button>

                <p class="text-sm text-gray-500">
                    Check back later or contact your group administrator for status updates.
                </p>
            </div>
        </x-bento-card>
    </div>
</div>
@endsection

