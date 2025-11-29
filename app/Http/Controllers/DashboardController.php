<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Task;

/**
 * متحكم لوحة المستخدم (DashboardController)
 *
 * الوصف (بالعربية): يعرض صفحة لوحة المستخدم الرئيسية التي تحتوي
 * على قوائم المهام الخاصة بالمستخدم الحالي مع دعم البحث والتقسيم
 * (pagination).
 */
class DashboardController extends Controller
{
    /**
     * Show user dashboard with paginated and searchable tasks.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $search = $request->query('search', '');

        $tasksQuery = Task::where('user_id', $user->id);

        if ($search !== '') {
            $tasksQuery->where(function ($query) use ($search) {
                $query->where('title', 'like', '%'.$search.'%')
                    ->orWhere('description', 'like', '%'.$search.'%');
            });
        }

        $tasks = $tasksQuery->orderBy('due_date', 'asc')->paginate(10)->withQueryString();

        return view('dashboard', [
            'tasks' => $tasks,
            'search' => $search,
        ]);
    }
}
