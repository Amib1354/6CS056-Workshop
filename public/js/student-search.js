(() => {
    const form = document.getElementById('student-search-form');

    if (!form) {
        return;
    }

    const input = document.getElementById('student-search');
    const tableBody = document.getElementById('student-table-body');
    const status = document.getElementById('student-status');
    const previousButton = document.getElementById('student-previous');
    const nextButton = document.getElementById('student-next');
    const pageLabel = document.getElementById('student-page');
    const baseUrl = form.dataset.baseUrl;
    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;
    let searchTimeout;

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

    function addDeleteForm(container, student) {
        const deleteForm = document.createElement('form');
        deleteForm.method = 'POST';
        deleteForm.action = baseUrl + '/' + encodeURIComponent(student.id);
        deleteForm.addEventListener('submit', (event) => {
            if (!window.confirm('Delete this student?')) {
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

    function buildStudentRow(student) {
        const row = document.createElement('tr');
        const studentUrl = baseUrl + '/' + encodeURIComponent(student.id);

        addCell(row, student.name);
        addCell(row, student.email);
        addCell(row, student.phone);

        const actions = document.createElement('td');
        const actionGroup = document.createElement('div');
        actionGroup.className = 'actions';
        addLink(actionGroup, 'View', studentUrl);
        addLink(actionGroup, 'Edit', studentUrl + '/edit');
        addDeleteForm(actionGroup, student);
        actions.appendChild(actionGroup);
        row.appendChild(actions);

        return row;
    }

    function renderStudents(students) {
        if (students.length === 0) {
            const row = document.createElement('tr');
            const cell = document.createElement('td');
            cell.colSpan = 4;
            cell.textContent = 'No students found.';
            row.appendChild(cell);
            tableBody.replaceChildren(row);
            status.textContent = 'No students found.';
            return;
        }

        tableBody.replaceChildren(...students.map(buildStudentRow));
        status.textContent = '';
    }

    function updateStudentPagination() {
        previousButton.disabled = currentStudentPage <= 1;
        nextButton.disabled = currentStudentPage >= lastStudentPage;
        pageLabel.textContent = 'Page ' + currentStudentPage + ' of ' + lastStudentPage;
    }

    async function loadStudents(page) {
        studentController?.abort();
        studentController = new AbortController();
        const controller = studentController;
        const params = new URLSearchParams({ page: String(page) });
        const search = input.value.trim();

        if (search !== '') {
            params.set('search', search);
        }

        status.className = 'muted';
        status.textContent = 'Loading students...';

        try {
            const response = await fetch(form.dataset.dataUrl + '?' + params.toString(), {
                headers: { Accept: 'application/json' },
                signal: controller.signal,
            });

            if (!response.ok) {
                throw new Error('Student request failed.');
            }

            const data = await response.json();
            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;
            renderStudents(data.students);
            updateStudentPagination();
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            tableBody.replaceChildren();
            status.className = 'error';
            status.textContent = 'Could not load students. Please try again.';
        }
    }

    input.addEventListener('input', () => {
        studentController?.abort();
        window.clearTimeout(searchTimeout);
        searchTimeout = window.setTimeout(() => loadStudents(1), 300);
    });

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        window.clearTimeout(searchTimeout);
        loadStudents(1);
    });

    nextButton.addEventListener('click', () => {
        if (currentStudentPage < lastStudentPage) {
            loadStudents(currentStudentPage + 1);
        }
    });

    previousButton.addEventListener('click', () => {
        if (currentStudentPage > 1) {
            loadStudents(currentStudentPage - 1);
        }
    });

    loadStudents(1);
})();
