<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();

        foreach ($users as $user) {
            Task::create([
                'user_id' => $user->id,
                'title' => 'Sample Task 1 for ' . $user->name,
                'description' => 'This is a sample task description.',
                'status' => 'pending',
                'due_date' => Carbon::now()->addDays(7)->toDateString(),
            ]);

            Task::create([
                'user_id' => $user->id,
                'title' => 'Sample Task 2 for ' . $user->name,
                'description' => 'Another sample task for testing.',
                'status' => 'in_progress',
                'due_date' => Carbon::now()->addDays(3)->toDateString(),
            ]);

            Task::create([
                'user_id' => $user->id,
                'title' => 'Completed Task for ' . $user->name,
                'description' => 'Completed task example.',
                'status' => 'completed',
                'due_date' => Carbon::now()->subDays(1)->toDateString(),
            ]);
        }
    }
}
