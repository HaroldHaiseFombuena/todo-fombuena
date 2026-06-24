<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test students index page.
     */
    public function test_students_index_renders_successfully(): void
    {
        $student = Student::factory()->create([
            'lastname' => 'Doe',
            'firstname' => 'John',
            'middlename' => 'Smith',
            'address' => '123 Main St',
            'course' => 'BSIT',
            'year_level' => '1st Year',
            'status' => true,
        ]);

        $response = $this->get('/students');

        $response->assertStatus(200);
        $response->assertSee('Doe');
        $response->assertSee('John');
        $response->assertSee('BSIT');
    }

    /**
     * Test student show page.
     */
    public function test_student_show_renders_successfully(): void
    {
        $student = Student::factory()->create([
            'lastname' => 'Doe',
            'firstname' => 'John',
            'middlename' => 'Smith',
            'address' => '123 Main St',
            'course' => 'BSIT',
            'year_level' => '1st Year',
            'status' => true,
        ]);

        $response = $this->get("/student/{$student->id}");

        $response->assertStatus(200);
        $response->assertJson([
            'lastname' => 'Doe',
            'firstname' => 'John',
            'course' => 'BSIT',
        ]);
    }

    /**
     * Test student show not found.
     */
    public function test_student_show_not_found(): void
    {
        $response = $this->get("/student/999");

        $response->assertStatus(200);
        $this->assertEquals('"Student Not Found"', $response->getContent());
    }

    /**
     * Test admin students index page.
     */
    public function test_admin_student_index_renders_successfully(): void
    {
        $student = Student::factory()->create([
            'lastname' => 'Doe',
            'firstname' => 'John',
            'middlename' => 'Smith',
            'address' => '123 Main St',
            'course' => 'BSIT',
            'year_level' => '1st Year',
            'status' => true,
        ]);

        $response = $this->get('/admin/student');

        $response->assertStatus(200);
        $response->assertSee('Students');
        $response->assertSee('Doe');
        $response->assertSee('John');
        $response->assertSee('BSIT');
    }

    /**
     * Test admin students index page pagination.
     */
    public function test_admin_student_index_paginates_records(): void
    {
        // Seed 15 students
        Student::factory()->count(15)->create();

        $response = $this->get('/admin/student');

        $response->assertStatus(200);
        // Page 1 should contain pagination links indicating multiple pages exist
        $response->assertSee('page=2');
    }
}
