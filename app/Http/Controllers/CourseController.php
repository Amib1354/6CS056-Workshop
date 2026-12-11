<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $courses = $this->coursesVisibleTo($request)
            ->when($search, fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('difficulty', 'like', "%{$search}%");
            }))
            ->orderBy('name')
            ->get();

        return view('courses.index', compact('courses', 'search'));
    }

    public function search(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $search = trim((string) ($validated['search'] ?? ''));

        $courses = $this->coursesVisibleTo($request)
            ->when($search, fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('difficulty', 'like', "%{$search}%");
            }))
            ->orderBy('name')
            ->get(['id', 'name', 'duration', 'fee', 'difficulty', 'is_active']);

        return response()->json([
            'courses' => $courses->map(fn (Course $course): array => [
                'id' => $course->id,
                'name' => $course->name,
                'duration' => $course->duration,
                'fee' => $course->fee,
                'difficulty' => $course->difficulty,
                'is_active' => $course->is_active,
            ])->values(),
        ]);
    }

    private function coursesVisibleTo(Request $request)
    {
        return $request->user()->role === 'admin'
            ? Course::query()
            : $request->user()->courses();
    }

    public function create()
    {
        return view('courses.create', ['course' => new Course()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data['is_active'] = $request->boolean('is_active');
        $course = $request->user()->courses()->create($data);

        return redirect()->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $data = $request->validate($this->rules());
        $data['is_active'] = $request->boolean('is_active');
        $course->update($data);

        return redirect()->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $name = $course->name;
        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', "Course {$name} deleted successfully!");
    }

    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'duration' => ['required', 'integer', 'min:1', 'max:520'],
            'fee' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'difficulty' => ['required', Rule::in(['easy', 'medium', 'hard'])],
        ];
    }
}
