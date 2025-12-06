@extends('layouts.app')

@section('title', 'Register Boarder - ExSPLicIT')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-white via-green-50/30 to-white flex items-center justify-center p-6">
    <div class="w-full max-w-md animate-slide-right">
        <div class="text-center mb-8">
            <h2 class="text-green-900 mb-2">Join a Group</h2>
            <p class="text-gray-600">
                Register as a boarder to join an existing boarding house group.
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

            <form method="POST" action="{{ route('register.boarder.submit') }}" class="space-y-5">
                @csrf

                <x-input
                    label="Full Name"
                    name="name"
                    value="{{ old('name') }}"
                    :error="$errors->first('name')"
                    :success="old('name') && !$errors->first('name')"
                    required
                />

                <x-input
                    label="Email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    :error="$errors->first('email')"
                    :success="old('email') && !$errors->first('email')"
                    required
                />

                <x-input
                    label="Group Code"
                    name="group_code"
                    value="{{ old('group_code') }}"
                    :error="$errors->first('group_code')"
                    :success="old('group_code') && !$errors->first('group_code')"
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
                    name="password_confirmation"
                    :error="$errors->first('password_confirmation')"
                    :success="old('password_confirmation') && !$errors->first('password_confirmation')"
                    required
                />

                <x-button type="submit" class="w-full mt-6" :loading="false">
                    Register as Boarder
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

