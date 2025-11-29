@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="max-w-md mx-auto">
        <x-card>
            <x-heading>Register</x-heading>

            <form method="POST" action="{{ route('register.post') }}" novalidate class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                        class="mt-1 block w-full rounded-md border-gray-200 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('name') border-red-600 @enderror" />
                    @error('name')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required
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

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm
                        Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required
                        class="mt-1 block w-full rounded-md border-gray-200 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" />
                </div>

                <div class="flex flex-col space-y-2">
                    <button type="submit"
                        class="w-full inline-flex justify-center items-center bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700 transition">Register</button>
                    <a href="{{ route('login') }}" class="text-center text-sm text-gray-600 hover:underline">Already have an
                        account? Login</a>
                </div>
            </form>
        </x-card>
    </div>
@endsection
