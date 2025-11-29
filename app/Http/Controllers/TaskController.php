<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use App\Http\Requests\TaskStoreRequest;
use App\Http\Requests\TaskUpdateRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Access\AuthorizationException;

/**
 * متحكم المهام (TaskController)
 *
 * الوصف (بالعربية): هذا الـ controller يتولى عمليات CRUD لموارد المهام
 * مثل عرض قائمة المهام، إنشاء مهمة جديدة، تعديلها وحذفها. يعمل ضمن
 * نطاق المستخدم المصادق (authenticated user) بحيث كل عملية مرتبطة
 * بمستخدم مالك المهمة.
 */
class TaskController extends Controller
{
    /**
     * Display paginated list of tasks filtered by authenticated user with search.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $search = $request->query('search', '');

        $query = Task::where('user_id', $user->id);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%'.$search.'%')
                    ->orWhere('description', 'like', '%'.$search.'%');
            });
        }

        $tasks = $query->orderBy('due_date')->paginate(10)->withQueryString();

        return view('tasks.index', compact('tasks', 'search'));
    }

    /**
     * Show the form for creating a new task.
     */
    public function create()
    {
        return view('tasks.create');
    }

    /**
     * Store a newly created task in storage.
     */
    public function store(TaskStoreRequest $request)
    {
        
        
        $data = $request->validated();
        $data['user_id'] = Auth::id();

        Task::create($data);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }

    /**
     * Show the form for editing the specified task.
     */
    public function edit(Task $task)
    {
        $this->authorizeTaskOwner($task);

        return view('tasks.edit', compact('task'));
    }

    /**
     * Update the specified task in storage.
     */
    public function update(TaskUpdateRequest $request, Task $task)
    {
        $this->authorizeTaskOwner($task);

        $task->update($request->validated());

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
    }

    /**
     * Remove the specified task from storage.
     */
    public function destroy(Task $task)
    {
        $this->authorizeTaskOwner($task);

        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully.');
    }

    /**
     * Check if authenticated user owns the task.
     */
   protected function authorizeTaskOwner(Task $task)
   {
       // بالعربية: نتأكد أن المستخدم الحالي هو مالك هذه المهمة وإلا نرمي استثناء
       if ($task->user_id !== Auth::id()) {
           throw new AuthorizationException('You are not authorized to access this task.');
       }
   }
    
}
