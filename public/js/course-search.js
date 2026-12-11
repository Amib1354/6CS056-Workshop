(() => {
    const form = document.getElementById('course-search-form');

    if (!form) {
        return;
    }

    const input = document.getElementById('course-search');
    const results = document.getElementById('course-results');
    const status = document.getElementById('course-search-status');
    const baseUrl = form.dataset.baseUrl;
    let searchTimeout;
    let searchController = null;

    function addCell(row, value) {
        const cell = document.createElement('td');
        cell.textContent = value;
        row.appendChild(cell);
        return cell;
    }

    function addLink(container, label, href) {
        const link = document.createElement('a');
        link.textContent = label;
        link.href = href;
        container.appendChild(link);
    }

    function addDeleteForm(container, course) {
        const deleteForm = document.createElement('form');
        deleteForm.method = 'POST';
        deleteForm.action = baseUrl + '/' + encodeURIComponent(course.id);
        deleteForm.addEventListener('submit', (event) => {
            if (!window.confirm('Delete this course?')) {
                event.preventDefault();
            }
        });

        const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
        [['_token', token], ['_method', 'DELETE']].forEach(([name, value]) => {
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = name;
            hidden.value = value;
            deleteForm.appendChild(hidden);
        });

        const button = document.createElement('button');
        button.type = 'submit';
        button.className = 'link-button';
        button.textContent = 'Delete';
        deleteForm.appendChild(button);
        container.appendChild(deleteForm);
    }

    function buildTableRow(course) {
        const row = document.createElement('tr');
        const courseUrl = baseUrl + '/' + encodeURIComponent(course.id);
        const duration = Number(course.duration);

        addCell(row, course.name);
        addCell(row, duration + ' ' + (duration === 1 ? 'week' : 'weeks'));
        addCell(row, Number(course.fee).toFixed(2));
        addCell(row, course.difficulty.charAt(0).toUpperCase() + course.difficulty.slice(1));
        addCell(row, course.is_active ? 'Active' : 'Inactive');

        const actions = document.createElement('td');
        const actionGroup = document.createElement('div');
        actionGroup.className = 'actions';
        addLink(actionGroup, 'View', courseUrl);
        addLink(actionGroup, 'Edit', courseUrl + '/edit');
        addDeleteForm(actionGroup, course);
        actions.appendChild(actionGroup);
        row.appendChild(actions);

        return row;
    }

    function renderCourses(courses) {
        if (courses.length === 0) {
            const row = document.createElement('tr');
            const cell = document.createElement('td');
            cell.colSpan = 6;
            cell.textContent = 'No courses found.';
            row.appendChild(cell);
            results.replaceChildren(row);
            status.textContent = 'No courses found.';
            return;
        }

        results.replaceChildren(...courses.map(buildTableRow));
        status.textContent = courses.length + (courses.length === 1 ? ' course found.' : ' courses found.');
    }

    async function searchCourses(search) {
        searchController?.abort();
        searchController = new AbortController();
        const controller = searchController;
        const params = new URLSearchParams();

        if (search !== '') {
            params.set('search', search);
        }

        const query = params.toString();
        const url = form.dataset.searchUrl + (query ? '?' + query : '');
        status.textContent = 'Searching courses...';
        status.className = 'muted';

        try {
            const response = await fetch(url, {
                headers: { Accept: 'application/json' },
                signal: controller.signal,
            });

            if (!response.ok) {
                throw new Error('Course search failed.');
            }

            const data = await response.json();
            renderCourses(data.courses);
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            results.replaceChildren();
            status.className = 'error';
            status.textContent = 'Could not search courses. Please try again.';
        }
    }

    input.addEventListener('input', () => {
        window.clearTimeout(searchTimeout);
        searchTimeout = window.setTimeout(() => {
            searchCourses(input.value.trim());
        }, 300);
    });

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        window.clearTimeout(searchTimeout);
        searchCourses(input.value.trim());
    });
})();
