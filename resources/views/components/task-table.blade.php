{{--
    مكون جدول المهام (task-table)
    متوقع: تمرير متغير `$tasks` الذي يحتوي على مجموعة من المهام (Collection أو Paginator).
    أثناء التكرار يُستخدم المتغير المحلي `$task` لكل صف.
--}}
<table class="min-w-full divide-y divide-gray-200">
    <thead class="bg-gray-50 dark:bg-gray-700">
        <tr>
            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Title</th>
            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Status</th>
            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Due
                Date</th>
            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Created At</th>
            <th scope="col"
                class="relative px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions
            </th>
        </tr>
    </thead>
    <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-800">
        @php
            $tasks = $tasks ?? collect();
        @endphp

        @if ($tasks->isEmpty())
            <tr>
                <td colspan="5"
                    class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500 dark:text-gray-300">No tasks
                    found.</td>
            </tr>
        @else
            @foreach ($tasks as $task)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">{{ $task->title }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        @php
                            $status = $task->status;
                            $label = str_replace('_', ' ', $status);
                            $badgeClass = 'bg-gray-200 text-gray-800';
                            if ($status === 'completed') {
                                $badgeClass = 'bg-green-100 text-green-800';
                            } elseif ($status === 'in_progress') {
                                $badgeClass = 'bg-amber-100 text-amber-800';
                            } elseif ($status === 'pending') {
                                $badgeClass = 'bg-gray-100 text-gray-800';
                            }
                        @endphp
                        <span
                            class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $badgeClass }}">{{ $label }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                        {{ optional($task->due_date)->format('Y-m-d') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                        {{ optional($task->created_at)->format('Y-m-d') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        <a href="{{ route('tasks.edit', $task) }}" class="text-indigo-600 hover:underline mr-3">Edit</a>
                        <form method="POST" action="{{ route('tasks.destroy', $task) }}" class="inline"
                            onsubmit="return confirm('Are you sure you want to delete this task?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        @endif
    </tbody>
</table>
