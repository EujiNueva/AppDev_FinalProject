@extends('layouts.app')

@section('title', 'Register Group - ExSPLicIT')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-white via-green-50/30 to-white flex items-center justify-center p-6">
    <div class="w-full max-w-md animate-slide-left">
        <div class="text-center mb-8">
            <h2 class="text-green-900 mb-2">Create a Group</h2>
            <p class="text-gray-600">
                Start your boarding house expense tracking group.
            </p>
        </div>

        <x-bento-card variant="form">
            @if(session('success'))
                <x-alert type="success" class="mb-6">
                    {{ session('success') }}
                </x-alert>
            @endif

            @if($errors->any())
                <x-alert type="error" class="mb-6">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </x-alert>
            @endif

            <form method="POST" action="{{ route('register.group.submit') }}" class="space-y-5">
                @csrf

                <x-input
                    label="Group Name"
                    name="groupName"
                    value="{{ old('groupName') }}"
                    :error="$errors->first('groupName')"
                    :success="old('groupName') && !$errors->first('groupName')"
                    required
                />

                <x-input
                    label="Group Limit (Members)"
                    type="number"
                    name="groupLimit"
                    value="{{ old('groupLimit', 10) }}"
                    :error="$errors->first('groupLimit')"
                    :success="old('groupLimit') && !$errors->first('groupLimit')"
                    min="1"
                    max="50"
                    required
                />

                <x-input
                    label="Password"
                    type="password"
                    name="password"
                    :error="$errors->first('password')"
                    :success="old('password') && !$errors->first('password')"
                    required
                />

                <x-input
                    label="Confirm Password"
                    type="password"
                    name="confirmPassword"
                    :error="$errors->first('confirmPassword')"
                    :success="old('confirmPassword') && !$errors->first('confirmPassword')"
                    required
                />

                <x-button type="submit" class="w-full mt-6" :loading="false">
                    Create Group
                </x-button>
            </form>

            <div class="mt-6 text-center">
                <a href="{{ route('home') }}" class="text-gray-600 hover:text-green-600 transition-colors duration-180">
                    Back to Home
                </a>
            </div>
        </x-bento-card>
    </div>
</div>
@endsection

