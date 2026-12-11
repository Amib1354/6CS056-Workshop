<x-layouts.app title="Students">
<div class="page-heading"><div><h1>Students</h1><p class="muted">Manage student records for the training institute.</p></div><a class="button" href="{{ route('students.create') }}">Create student</a></div>
<x-alert :message="session('success')" />
<div class="card">
    <form class="search" id="student-search-form" data-data-url="{{ route('students.data') }}" data-base-url="{{ url('/students') }}">
        <label for="student-search">Search students</label>
        <input id="student-search" type="search" placeholder="Search by name, email, or phone" autocomplete="off">
        <button type="submit">Search</button>
    </form>
    <p id="student-status" class="muted" role="status" aria-live="polite">Loading students...</p>
    <div class="table-wrap"><table><thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr></thead><tbody id="student-table-body"></tbody></table></div>
    <div class="pagination" id="student-pagination" aria-label="Student pages">
        <button class="secondary" type="button" id="student-previous" disabled>Previous</button>
        <span id="student-page" aria-live="polite">Page 1</span>
        <button type="button" id="student-next" disabled>Next</button>
    </div>
</div>
<noscript><p class="error">Enable JavaScript to search and page through students.</p></noscript>
<script src="{{ asset('js/student-search.js') }}" defer></script>
</x-layouts.app>
