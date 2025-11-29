{{--
    صفحة عرض المهام للمستخدم (tasks.index)
    المتغيرات المتوقعة:
    - $tasks: Paginator أو مجموعة من مهام المستخدم (LengthAwarePaginator)
    - $search: نص البحث (قد يكون فارغًا)
--}}
@extends('layouts.app')

@section('title', 'My Tasks')

@section('content')
    <x-heading>My Tasks</x-heading>

    <div class="mb-6 flex justify-between items-center">
        <form method="GET" action="{{ route('tasks.index') }}" class="w-full max-w-md">
            <input type="text" name="search" value="{{ old('search', $search ?? '') }}" placeholder="Search tasks..."
                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                autocomplete="off" />
        </form>
        <a href="{{ route('tasks.create') }}"
            class="ml-4 inline-block bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">Create
            Task</a>
    </div>

    @if (session('success'))
        <div class="mb-4 text-green-600 font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <x-card>
        <x-task-table :tasks="$tasks" />

        <div class="mt-4">
            <x-pagination :paginator="$tasks" />
        </div>
    </x-card>
@endsection
