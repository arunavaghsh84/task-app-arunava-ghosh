<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

/**
 * Task API Test
 *
 * Comprehensive feature tests for Task CRUD operations, validation,
 * pagination, filtering, and soft deletes.
 */
class TaskApiTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**
     * Test: Create task successfully (201 status)
     */
    public function test_can_create_task_successfully(): void
    {
        $taskData = [
            'title' => 'Complete project documentation',
            'description' => 'Write comprehensive documentation for the API',
            'status' => 'pending',
            'due_date' => now()->addDays(7)->format('Y-m-d'),
        ];

        $response = $this->postJson('/api/tasks', $taskData);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'title',
                    'description',
                    'status',
                    'due_date',
                    'created_at',
                    'updated_at',
                ],
            ])
            ->assertJson([
                'data' => [
                    'title' => $taskData['title'],
                    'description' => $taskData['description'],
                    'status' => $taskData['status'],
                ],
            ]);

        $this->assertDatabaseHas('tasks', [
            'title' => $taskData['title'],
            'status' => $taskData['status'],
        ]);
    }

    /**
     * Test: Create task validation fails (422 status)
     */
    public function test_create_task_validation_fails(): void
    {
        // Test missing required fields
        $response = $this->postJson('/api/tasks', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title', 'status']);

        // Test invalid status value
        $response = $this->postJson('/api/tasks', [
            'title' => 'Test Task',
            'status' => 'invalid_status',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['status']);

        // Test title exceeds max length
        $response = $this->postJson('/api/tasks', [
            'title' => str_repeat('a', 256),
            'status' => 'pending',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);

        // Test due_date in the past
        $response = $this->postJson('/api/tasks', [
            'title' => 'Test Task',
            'status' => 'pending',
            'due_date' => now()->subDays(1)->format('Y-m-d'),
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['due_date']);
    }

    /**
     * Test: List all tasks with pagination
     */
    public function test_can_list_all_tasks(): void
    {
        // Create 15 tasks to test pagination (10 per page)
        Task::factory()->count(15)->create();

        $response = $this->getJson('/api/tasks');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'title',
                        'description',
                        'status',
                        'due_date',
                        'created_at',
                        'updated_at',
                    ],
                ],
                'meta' => [
                    'total',
                    'count',
                    'per_page',
                    'current_page',
                    'total_pages',
                ],
            ]);

        $responseData = $response->json();
        $this->assertCount(10, $responseData['data']); // 10 per page
        $this->assertEquals(15, (int) $responseData['meta']['total']);
    }

    /**
     * Test: Update task successfully (200 status)
     */
    public function test_can_update_task(): void
    {
        $task = Task::factory()->create([
            'status' => 'pending',
        ]);

        $updateData = [
            'status' => 'in_progress',
            'description' => 'Updated description',
        ];

        $response = $this->putJson("/api/tasks/{$task->id}", $updateData);

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $task->id,
                    'status' => 'in_progress',
                    'description' => 'Updated description',
                ],
            ]);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => 'in_progress',
        ]);
    }

    /**
     * Test: Delete task (soft delete - 204 status)
     */
    public function test_can_delete_task(): void
    {
        $task = Task::factory()->create();

        $response = $this->deleteJson("/api/tasks/{$task->id}");

        $response->assertStatus(204);

        // Verify soft delete
        $this->assertSoftDeleted('tasks', [
            'id' => $task->id,
        ]);
    }

    /**
     * Test: Filter tasks by status (bonus feature)
     */
    public function test_can_filter_tasks_by_status(): void
    {
        // Create tasks with different statuses
        Task::factory()->count(5)->create(['status' => 'pending']);
        Task::factory()->count(3)->create(['status' => 'in_progress']);
        Task::factory()->count(2)->create(['status' => 'completed']);

        // Test filtering by pending status
        $response = $this->getJson('/api/tasks?status=pending');

        $response->assertStatus(200);
        $this->assertEquals(5, (int) $response->json('meta.total'));

        // Test filtering by in_progress status
        $response = $this->getJson('/api/tasks?status=in_progress');

        $response->assertStatus(200);
        $this->assertEquals(3, (int) $response->json('meta.total'));
    }

    /**
     * Test: Pagination works correctly (bonus feature)
     */
    public function test_pagination_works(): void
    {
        Task::factory()->count(25)->create();

        // Test first page
        $response = $this->getJson('/api/tasks?page=1');

        $response->assertStatus(200);
        $this->assertCount(10, $response->json('data'));
        $this->assertEquals(1, (int) $response->json('meta.current_page'));

        // Test second page
        $response = $this->getJson('/api/tasks?page=2');

        $response->assertStatus(200);
        $this->assertCount(10, $response->json('data'));
        $this->assertEquals(2, (int) $response->json('meta.current_page'));

        // Test third page
        $response = $this->getJson('/api/tasks?page=3');

        $response->assertStatus(200);
        $this->assertCount(5, $response->json('data'));
        $this->assertEquals(3, (int) $response->json('meta.current_page'));
    }

    /**
     * Test: Soft deleted tasks are not shown (bonus feature)
     */
    public function test_soft_deleted_tasks_not_shown(): void
    {
        $task1 = Task::factory()->create();
        $task2 = Task::factory()->create();
        $task3 = Task::factory()->create();

        // Delete one task
        $task2->delete();

        // Get all tasks
        $response = $this->getJson('/api/tasks');

        $response->assertStatus(200);

        // Should only show 2 tasks (task2 is soft deleted)
        $this->assertEquals(2, (int) $response->json('meta.total'));

        // Verify deleted task is not in response
        $taskIds = collect($response->json('data'))->pluck('id')->toArray();
        $this->assertNotContains($task2->id, $taskIds);
        $this->assertContains($task1->id, $taskIds);
        $this->assertContains($task3->id, $taskIds);
    }
}
