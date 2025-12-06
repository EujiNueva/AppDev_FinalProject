@extends('layouts.app')

@section('title', 'Group Created - ExSPLicIT')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-white via-green-50/30 to-white flex items-center justify-center">
    <x-navbar />

    <div class="w-full px-6">
        <div class="max-w-2xl mx-auto pt-24">
            <!-- Success Card -->
            <x-bento-card variant="info" class="text-center">
                <div class="mb-6">
                    <div class="w-16 h-16 rounded-2xl bg-green-100 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>

                <h1 class="text-green-900 mb-2 text-3xl font-bold">Group Created Successfully!</h1>
                <p class="text-gray-600 mb-6">Your group "{{ $group->name }}" is ready. Share the code below with your boarders.</p>

                <!-- Group Code Display -->
                <div class="bg-green-50 border-2 border-green-200 rounded-2xl p-8 mb-8">
                    <div class="text-gray-600 text-sm mb-2">Group Code</div>
                    <div class="text-5xl font-bold text-green-600 mb-4 font-mono tracking-widest">{{ $group->group_code }}</div>
                    <p class="text-gray-600 text-sm">Share this code with boarders to join your group</p>
                </div>

                <!-- Admin Credentials -->
                <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6 mb-8 text-left">
                    <div class="font-semibold text-gray-900 mb-3">Admin Login Credentials</div>
                    <div class="space-y-3 text-sm">
                        <div>
                            <span class="text-gray-600">Email:</span>
                            <div class="font-mono bg-white p-2 rounded border border-gray-200 mt-1">{{ $group->admin->email }}</div>
                        </div>
                        <div>
                            <span class="text-gray-600">Password:</span>
                            <div class="text-gray-500 text-xs mt-1">Use the password you set during registration</div>
                        </div>
                    </div>
                </div>

                <!-- Group Details -->
                <div class="bg-gray-50 rounded-2xl p-6 mb-8 text-left">
                    <div class="font-semibold text-gray-900 mb-3">Group Details</div>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Group Name:</span>
                            <span class="font-medium">{{ $group->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Member Limit:</span>
                            <span class="font-medium">{{ $group->limit }} members</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Created:</span>
                            <span class="font-medium">{{ $group->created_at->format('M j, Y H:i A') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Copy Code Button -->
                <div class="mb-6">
                    <button 
                        onclick="copyToClipboard('{{ $group->group_code }}')" 
                        class="w-full px-6 py-3 rounded-2xl bg-green-600 hover:bg-green-700 text-white font-semibold transition-all"
                        id="copyBtn"
                    >
                        📋 Copy Group Code
                    </button>
                    <div id="copyNotification" class="hidden mt-2 text-green-600 text-sm font-medium">
                        ✓ Copied to clipboard!
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-3">
                    <x-button href="{{ route('admin.login') }}" class="flex-1">
                        Go to Admin Login
                    </x-button>
                    <x-button href="{{ route('home') }}" variant="secondary" class="flex-1">
                        Back to Home
                    </x-button>
                </div>
            </x-bento-card>

            <!-- Info Box -->
            <x-bento-card variant="form" class="mt-6">
                <div class="text-sm text-gray-600">
                    <strong class="text-gray-900">Next Steps:</strong>
                    <ul class="list-disc list-inside mt-2 space-y-1">
                        <li>Share the group code above with your boarders</li>
                        <li>Boarders will use this code to register and join your group</li>
                        <li>You can approve or reject pending boarder registrations from your admin dashboard</li>
                        <li>Once approved, boarders can log in and start tracking expenses</li>
                    </ul>
                </div>
            </x-bento-card>
        </div>
    </div>
</div>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        const btn = document.getElementById('copyBtn');
        const notification = document.getElementById('copyNotification');
        
        btn.disabled = true;
        btn.textContent = '✓ Copied!';
        notification.classList.remove('hidden');
        
        setTimeout(function() {
            btn.disabled = false;
            btn.textContent = '📋 Copy Group Code';
            notification.classList.add('hidden');
        }, 2000);
    });
}
</script>
@endsection