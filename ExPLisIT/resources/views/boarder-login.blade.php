@extends('layouts.app')

@section('title', 'Boarder Login - ExSPLicIT')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-white via-green-50/30 to-white flex items-center justify-center p-6">
    <div class="w-full max-w-md animate-slide-right">
        <div class="text-center mb-8">
            <h2 class="text-green-900 mb-2">Boarder Login</h2>
            <p class="text-gray-600">
                Sign in to your boarding house group account.
            </p>
        </div>

        <x-bento-card variant="form">
            @if(session('success'))
                <x-alert type="success" class="mb-6">
                    {{ session('success') }}
                </x-alert>
            @endif

            @if(session('error'))
                <x-alert type="error" class="mb-6">
                    {{ session('error') }}
                </x-alert>
            @endif

            @if($errors->any())
                <x-alert type="error" class="mb-6">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach>
                    </ul>
                </x-alert>
            @endif

            <form method="POST" action="{{ route('boarder.login.submit') }}" class="space-y-5">
                @csrf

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
                    label="Password"
                    type="password"
                    name="password"
                    :error="$errors->first('password')"
                    :success="old('password') && !$errors->first('password')"
                    required
                />

                <x-button type="submit" class="w-full mt-6" :loading="false">
                    Sign In
                </x-button>
            </form>

            <div class="mt-6 text-center space-y-2">
                <a href="{{ route('register.boarder') }}" class="block text-gray-600 hover:text-green-600 transition-colors duration-180">
                    Don't have an account? Register here
                </a>
                <a href="{{ route('home') }}" class="block text-gray-600 hover:text-green-600 transition-colors duration-180">
                    Back to Home
                </a>
            </div>
        </x-bento-card>
    </div>
</div>
@endsection

