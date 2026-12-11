<x-layouts.app title="Courses">
<div class="page-heading"><div><h1>Courses</h1><p class="muted">Manage the courses offered by the training institute.</p></div><a class="button" href="{{ route('courses.create') }}">Create course</a></div>
<x-alert :message="session('success')" />
<div class="card">
<form class="search" id="course-search-form" method="GET" action="{{ route('courses.index') }}" data-search-url="{{ route('courses.search') }}" data-base-url="{{ url('/courses') }}">
<label for="course-search">Search courses</label><input id="course-search" type="search" name="search" value="{{ $search }}" placeholder="Search by course, description, or difficulty" autocomplete="off">
<button type="submit">Search</button>@if ($search !== '')<a class="button secondary" href="{{ route('courses.index') }}">Clear</a>@endif
</form>
<p id="course-search-status" class="muted" role="status" aria-live="polite"></p>
<div class="table-wrap"><table><thead><tr><th>Course</th><th>Duration</th><th>Fee</th><th>Difficulty</th><th>Status</th><th>Actions</th></tr></thead><tbody id="course-results">
@forelse ($courses as $course)
<tr><td>{{ $course->name }}</td><td>{{ $course->duration }} {{ \Illuminate\Support\Str::plural('week', $course->duration) }}</td><td>{{ number_format((float) $course->fee, 2) }}</td><td>{{ ucfirst($course->difficulty) }}</td><td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
<td><div class="actions"><a href="{{ route('courses.show', $course) }}">View</a><a href="{{ route('courses.edit', $course) }}">Edit</a>
<x-delete-form :action="route('courses.destroy', $course)" item="course" /></div></td></tr>
@empty<tr><td colspan="6">No courses found.</td></tr>@endforelse
</tbody></table></div>
</div>
<script src="{{ asset('js/course-search.js') }}" defer></script>
</x-layouts.app>
