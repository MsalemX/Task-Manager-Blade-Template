<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_tasks_routes()
    {
        $response = $this->get(route('tasks.index'));
        $response->assertRedirect(route('login'));

        $response = $this->get(route('tasks.create'));
        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_create_task()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $data = [
            'title' => 'New Task',
            'description' => 'Task description',
            'status' => 'pending',
            'due_date' => now()->addDay()->toDateString(),
        ];

        $response = $this->post(route('tasks.store'), $data);

        $response->assertRedirect(route('tasks.index'));
        $this->assertDatabaseHas('tasks', ['title' => 'New Task', 'user_id' => $user->id]);
    }

    public function test_task_creation_fails_with_invalid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $data = [
            'title' => '',
            'status' => 'invalid_status',
            'due_date' => now()->subDay()->toDateString(),
        ];

        $response = $this->post(route('tasks.store'), $data);

        $response->assertSessionHasErrors(['title', 'status', 'due_date']);
    }

    public function test_authenticated_user_can_edit_their_task()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $task = Task::factory()->create(['user_id' => $user->id]);

        $response = $this->get(route('tasks.edit', $task));
        $response->assertStatus(200);

        $updateData = [
            'title' => 'Updated Title',
            'description' => 'Updated description',
            'status' => 'completed',
            'due_date' => now()->addDay()->toDateString(),
        ];

        $response = $this->put(route('tasks.update', $task), $updateData);

        $response->assertRedirect(route('tasks.index'));
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'title' => 'Updated Title']);
    }

    public function test_user_cannot_edit_others_tasks()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $task = Task::factory()->create(['user_id' => $otherUser->id]);

        $this->actingAs($user);

        $response = $this->get(route('tasks.edit', $task));
        $response->assertStatus(403);

        $response = $this->put(route('tasks.update', $task), [
            'title' => 'Hacked',
            'status' => 'pending',
            'due_date' => now()->addDay()->toDateString(),
        ]);
        $response->assertStatus(403);
    }

    public function test_authenticated_user_can_delete_their_task()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $task = Task::factory()->create(['user_id' => $user->id]);

        $response = $this->delete(route('tasks.destroy', $task));

        $response->assertRedirect(route('tasks.index'));
        $this->assertDeleted($task);
    }

    public function test_user_cannot_delete_others_tasks()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $task = Task::factory()->create(['user_id' => $otherUser->id]);

        $this->actingAs($user);

        $response = $this->delete(route('tasks.destroy', $task));
        $response->assertStatus(403);
    }
}
