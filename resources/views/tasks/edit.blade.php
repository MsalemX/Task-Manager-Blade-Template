@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
    <x-heading>Edit Task</x-heading>

    <x-card>
        <x-form method="POST" action="{{ route('tasks.update', ['task' => $task->id]) }}">
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
                    <input id="title" name="title" type="text" value="{{ old('title', $task->title) }}" required
                        maxlength="255"
                        class="mt-1 block w-full rounded-md border-gray-200 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('title') border-red-600 @enderror" />
                    @error('title')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                    <select id="status" name="status" required
                        class="mt-1 block w-full rounded-md border-gray-200 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('status') border-red-600 @enderror">
                        <option value="" disabled {{ old('status', $task->status) === null ? 'selected' : '' }}>Select
                            status</option>
                        <option value="pending" {{ old('status', $task->status) === 'pending' ? 'selected' : '' }}>Pending
                        </option>
                        <option value="in_progress" {{ old('status', $task->status) === 'in_progress' ? 'selected' : '' }}>
                            In Progress</option>
                        <option value="completed" {{ old('status', $task->status) === 'completed' ? 'selected' : '' }}>
                            Completed</option>
                    </select>
                    @error('status')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea id="description" name="description" rows="4"
                        class="mt-1 block w-full rounded-md border-gray-200 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('description') border-red-600 @enderror">{{ old('description', $task->description) }}</textarea>
                    @error('description')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="due_date" class="block text-sm font-medium text-gray-700">Due Date</label>
                    <input id="due_date" name="due_date" type="date"
                        value="{{ old('due_date', $task->due_date->toDateString()) }}" required
                        class="mt-1 block w-full rounded-md border-gray-200 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('due_date') border-red-600 @enderror" />
                    @error('due_date')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center space-x-3 md:justify-end md:col-span-2">
                    <a href="{{ route('tasks.index') }}" class="text-sm text-gray-600 hover:underline">Cancel</a>
                    <button type="submit"
                        class="inline-flex items-center bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">Update
                        Task</button>
                </div>
            </div>
        </x-form>
    </x-card>
@endsection
