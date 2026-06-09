<?php

namespace Tests\Feature;

use App\Models\Todo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TodoControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test the index page returns a successful response and lists todos.
     */
    public function test_todos_index_renders_successfully(): void
    {
        $todo = Todo::factory()->create([
            'title' => 'Learn Laravel Testing',
            'priority' => 'high',
            'status' => 'pending',
        ]);

        $response = $this->get('/todos');

        $response->assertStatus(200);
        $response->assertSee('Learn Laravel Testing');
        $response->assertSee('High');
    }

    /**
     * Test a todo can be successfully created with valid data.
     */
    public function test_todo_can_be_created_with_valid_data(): void
    {
        $response = $this->post('/todos', [
            'title' => 'Build a beautiful Todo App',
            'priority' => 'medium',
            'status' => 'pending',
            'due_date' => now()->addDays(5)->format('Y-m-d H:i:s'),
        ]);

        $response->assertRedirect('/todos');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('todos', [
            'title' => 'Build a beautiful Todo App',
            'priority' => 'medium',
            'status' => 'pending',
        ]);
    }

    /**
     * Test creating a todo validation failures.
     */
    public function test_todo_creation_fails_validation_for_invalid_data(): void
    {
        // Missing title, invalid priority, invalid status
        $response = $this->post('/todos', [
            'title' => '',
            'priority' => 'super-high',
            'status' => 'in-progress',
        ]);

        $response->assertSessionHasErrors(['title', 'priority', 'status']);
        $this->assertDatabaseEmpty('todos');
    }

    /**
     * Test a todo can be updated with valid data.
     */
    public function test_todo_can_be_updated(): void
    {
        $todo = Todo::factory()->create([
            'title' => 'Initial Title',
            'priority' => 'normal',
            'status' => 'pending',
        ]);

        $response = $this->put("/todos/{$todo->id}", [
            'title' => 'Updated Title',
            'priority' => 'high',
            'status' => 'completed',
            'due_date' => now()->addDays(2)->format('Y-m-d H:i:s'),
        ]);

        $response->assertRedirect('/todos');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('todos', [
            'id' => $todo->id,
            'title' => 'Updated Title',
            'priority' => 'high',
            'status' => 'completed',
        ]);
    }

    /**
     * Test updating a todo validation failures.
     */
    public function test_todo_update_fails_validation_for_invalid_data(): void
    {
        $todo = Todo::factory()->create([
            'title' => 'Initial Title',
            'priority' => 'normal',
            'status' => 'pending',
        ]);

        $response = $this->put("/todos/{$todo->id}", [
            'title' => '',
            'priority' => 'unknown',
            'status' => 'done',
        ]);

        $response->assertSessionHasErrors(['title', 'priority', 'status']);
        $this->assertDatabaseHas('todos', [
            'id' => $todo->id,
            'title' => 'Initial Title',
        ]);
    }

    /**
     * Test a todo can be deleted.
     */
    public function test_todo_can_be_deleted(): void
    {
        $todo = Todo::factory()->create();

        $response = $this->delete("/todos/{$todo->id}");

        $response->assertRedirect('/todos');
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('todos', [
            'id' => $todo->id,
        ]);
    }
}

