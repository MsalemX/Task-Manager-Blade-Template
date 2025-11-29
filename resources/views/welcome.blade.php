@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
    <div
        class="min-h-screen bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 flex items-center justify-center px-4 py-16">
        <div
            class="bg-white/20 backdrop-blur-lg shadow-2xl rounded-3xl p-10 max-w-2xl w-full text-center border border-white/30">
            <h1 class="text-6xl font-extrabold mb-6 text-white drop-shadow-lg tracking-wide">
                {{ config('app.name', 'Laravel') }}
            </h1>

            <p class="text-lg text-white/90 mb-10 leading-relaxed">
                Welcome to the Task Manager application. Easily organize your workflow and stay productive.
            </p>

            <div class="flex items-center justify-center space-x-6 mt-4">
                <a href="{{ route('login') }}"
                    class="px-8 py-3 text-lg font-semibold bg-white text-indigo-700 rounded-full shadow-md hover:shadow-xl hover:scale-105 transition transform duration-300">
                    Login
                </a>

                <a href="{{ route('register') }}"
                    class="px-8 py-3 text-lg font-semibold bg-indigo-700 text-white rounded-full shadow-md hover:shadow-xl hover:scale-105 transition transform duration-300">
                    Register
                </a>
            </div>
        </div>
    </div>
@endsection
