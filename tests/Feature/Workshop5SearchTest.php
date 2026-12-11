<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Workshop5SearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_course_search_only_returns_the_users_courses(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $otherUser = User::factory()->create(['role' => 'user']);

        $this->createCourse($owner, 'PHP for Beginners');
        $this->createCourse($otherUser, 'PHP Security');

        $this->actingAs($owner)
            ->getJson(route('courses.search', ['search' => 'PHP']))
            ->assertOk()
            ->assertJsonCount(1, 'courses')
            ->assertJsonPath('courses.0.name', 'PHP for Beginners');
    }

    public function test_admin_course_search_can_find_courses_from_all_users(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $otherUser = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->createCourse($owner, 'Laravel Basics');
        $this->createCourse($otherUser, 'Advanced Laravel');

        $this->actingAs($admin)
            ->getJson(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()
            ->assertJsonCount(2, 'courses');
    }

    public function test_student_page_loads_separately_from_student_data(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('students.index'))
            ->assertOk()
            ->assertSee('student-table-body')
            ->assertSee('student-search.js');
    }

    public function test_student_data_searches_and_returns_requested_page_information(): void
    {
        $user = User::factory()->create();

        for ($index = 1; $index <= 11; $index++) {
            Student::create([
                'name' => 'Learner ' . str_pad((string) $index, 2, '0', STR_PAD_LEFT),
                'email' => 'learner' . $index . '@example.test',
                'phone' => '555-' . str_pad((string) $index, 4, '0', STR_PAD_LEFT),
            ]);
        }

        Student::create([
            'name' => 'Jordan Searchable',
            'email' => 'jordan@example.test',
            'phone' => '555-9000',
        ]);

        $this->actingAs($user)
            ->getJson(route('students.data', ['page' => 2]))
            ->assertOk()
            ->assertJsonCount(2, 'students')
            ->assertJsonPath('current_page', 2)
            ->assertJsonPath('last_page', 2);

        $this->actingAs($user)
            ->getJson(route('students.data', ['search' => '555-9000']))
            ->assertOk()
            ->assertJsonCount(1, 'students')
            ->assertJsonPath('students.0.name', 'Jordan Searchable')
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 1);
    }

    private function createCourse(User $owner, string $name): Course
    {
        return Course::create([
            'user_id' => $owner->id,
            'name' => $name,
            'description' => 'Workshop test course',
            'duration' => 8,
            'fee' => 1000,
            'difficulty' => 'easy',
            'is_active' => true,
        ]);
    }
}
