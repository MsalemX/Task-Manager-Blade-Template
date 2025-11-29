<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Task;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    protected $model = Task::class;

    /**
     * مصنع بيانات مهمة (Task Factory)
     *
     * الوصف: يولد بيانات تجريبية للمهمة تستخدم أثناء الاختبارات وعمليات التهيئة.
     * الحقول المولدة: title, description, status, due_date, user_id
     */

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'status' => fake()->randomElement(['pending', 'in_progress', 'completed']),
            'due_date' => now()->addDays(fake()->numberBetween(1, 30))->toDateString(),
            'user_id' => User::factory(),
        ];
    }
}
