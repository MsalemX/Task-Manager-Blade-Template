@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="max-w-md mx-auto">
        <x-card>
            <x-heading>Login</x-heading>

            @if (session('status'))
                <div class="mb-4 text-green-600">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" novalidate class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                        class="mt-1 block w-full rounded-md border-gray-200 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('email') border-red-600 @enderror" />
                    @error('email')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input id="password" name="password" type="password" required
                        class="mt-1 block w-full rounded-md border-gray-200 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('password') border-red-600 @enderror" />
                    @error('password')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox" class="mr-2"
                            {{ old('remember') ? 'checked' : '' }} />
                        <label for="remember" class="text-sm text-gray-700 select-none">Remember Me</label>
                    </div>
                    <a href="#" class="text-sm text-indigo-600 hover:underline">Forgot?</a>
                </div>

                <div class="flex flex-col space-y-2">
                    <button type="submit"
                        class="w-full inline-flex justify-center items-center bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700 transition">Login</button>
                    <a href="{{ route('register') }}" class="text-center text-sm text-gray-600 hover:underline">Don't have
                        an account? Register</a>
                </div>
            </form>
        </x-card>
    </div>
@endsection
