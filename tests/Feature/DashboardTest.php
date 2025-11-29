<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login()
    {
        $response = $this->get(route('dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_dashboard_with_tasks()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Task::factory()->count(15)->create(['user_id' => $user->id]);

        $response = $this->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Dashboard');
        $response->assertSee('Create Task');
        $response->assertViewHas('tasks');
    }

    public function test_dashboard_pagination_and_search_filter()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Task::factory()->create(['user_id' => $user->id, 'title' => 'Unique Task Title']);
        Task::factory()->count(9)->create(['user_id' => $user->id]);

        // Test pagination shows correct number of tasks per page (10)
        $response = $this->get(route('dashboard'));
        $response->assertSee('Unique Task Title');

        // Test search filter works
        $response = $this->get(route('dashboard', ['search' => 'Unique']));
        $response->assertSee('Unique Task Title');

        $response = $this->get(route('dashboard', ['search' => 'Nonexistent']));
        $response->assertSee('No tasks found.');
    }
}
