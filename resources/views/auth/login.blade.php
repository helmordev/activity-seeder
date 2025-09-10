@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="flex items-center justify-center min-h-screen p-4">
    <div class="w-full max-w-md">
        <div class="bg-secondary rounded-2xl shadow-xl p-8">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-primary mb-2">Login Account</h2>
            </div>

            @if(session('error'))
                <div class="mb-6 p-4 bg-red-800 border border-red-700 text-red-300 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            @error('login')
            <div class="mb-6 p-4 bg-red-800 border border-red-700 text-red-300 rounded-lg">
                {{ $message }}
            </div>
            @enderror

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="username" class="block text-sm font-medium text-gray-300 mb-2">Username</label>
                    <input type="text"
                           id="username"
                           name="username"
                           value="{{ old('username') }}"
                           class="w-full px-4 py-3 border border-gray-700 bg-gray-900 text-white rounded-lg focus:ring-2 focus:ring-primary focus:border-primary transition duration-200 @error('email') border-red-500 @enderror"
                           placeholder="Enter your username"
                           required>
                    @error('username')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-300 mb-2">Password</label>
                    <input type="password"
                           id="password"
                           name="password"
                           class="w-full px-4 py-3 border border-gray-700 bg-gray-900 text-white rounded-lg focus:ring-2 focus:ring-primary focus:border-primary transition duration-200 @error('password') border-red-500 @enderror"
                           placeholder="Enter your password"
                           required>
                    @error('password')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center">
                    <input type="checkbox"
                           id="remember"
                           name="remember"
                           class="h-4 w-4 text-primary focus:ring-primary border-gray-700 rounded bg-gray-900">
                    <label for="remember" class="ml-2 block text-sm text-gray-300">
                        Remember me
                    </label>
                </div>

                <button type="submit"
                        class="w-full btn-primary">
                    Sign In
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-gray-400">
                    Don't have an account?
                    <a href="{{ route('signup') }}" class="text-primary hover:underline font-semibold transition duration-200">
                        Sign up here
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
