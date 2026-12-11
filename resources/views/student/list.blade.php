
<x-layouts.app title="Students">

    <h1>Students</h1>

    <a href="{{ route('students.create') }}">Create Student</a>

    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search by name, email or phone..."
        >
    </div>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
            <tr>
                <td colspan="5">Loading students...</td>
            </tr>
        </tbody>
    </table>

    <div class="pagination">
        <button type="button" id="student-previous" disabled>
            Previous
        </button>

        <span id="student-page">Page 1</span>

        <button type="button" id="student-next" disabled>
            Next
        </button>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const searchInput = document.getElementById('student-search');
                const tableBody = document.getElementById('student-table-body');
                const previousButton = document.getElementById('student-previous');
                const nextButton = document.getElementById('student-next');
                const pageLabel = document.getElementById('student-page');

                const dataUrl = "{{ route('students.data') }}";

                let currentStudentPage = 1;
                let lastStudentPage = 1;
                let studentController = null;
                let debounceTimer = null;

                function escapeHtml(value) {
                    return String(value ?? '').replace(/[&<>"']/g, function (character) {
                        return {
                            '&': '&amp;',
                            '<': '&lt;',
                            '>': '&gt;',
                            '"': '&quot;',
                            "'": '&#039;'
                        }[character];
                    });
                }

                function renderStudents(students) {
                    if (students.length === 0) {
                        return '<tr><td colspan="5">No students found.</td></tr>';
                    }

                    return students.map(function (student) {
                        return `
                            <tr>
                                <td>${escapeHtml(student.id)}</td>
                                <td>${escapeHtml(student.name)}</td>
                                <td>${escapeHtml(student.email)}</td>
                                <td>${escapeHtml(student.phone)}</td>
                                <td>
                                    <a href="/students/${encodeURIComponent(student.id)}">View</a>
                                    <a href="/students/${encodeURIComponent(student.id)}/edit">Edit</a>
                                </td>
                            </tr>
                        `;
                    }).join('');
                }

                function updateStudentPagination(currentPage, lastPage) {
                    pageLabel.textContent = `Page ${currentPage} of ${lastPage}`;
                    previousButton.disabled = currentPage <= 1;
                    nextButton.disabled = currentPage >= lastPage;
                }

                async function loadStudents(page = 1) {
                    if (studentController) {
                        studentController.abort();
                    }

                    studentController = new AbortController();

                    const params = new URLSearchParams({
                        search: searchInput.value.trim(),
                        page: page
                    });

                    try {
                        const response = await fetch(`${dataUrl}?${params}`, {
                            headers: {
                                'Accept': 'application/json'
                            },
                            signal: studentController.signal
                        });

                        if (!response.ok) {
                            throw new Error('Unable to load students.');
                        }

                        const data = await response.json();

                        currentStudentPage = data.current_page;
                        lastStudentPage = data.last_page;

                        tableBody.innerHTML = renderStudents(data.students);

                        updateStudentPagination(
                            currentStudentPage,
                            lastStudentPage
                        );

                    } catch (error) {
                        if (error.name === 'AbortError') {
                            return;
                        }

                        tableBody.innerHTML =
                            '<tr><td colspan="5">Unable to load students. Please try again.</td></tr>';

                        console.error(error);
                    }
                }

                searchInput.addEventListener('input', function () {
                    clearTimeout(debounceTimer);

                    debounceTimer = setTimeout(function () {
                        loadStudents(1);
                    }, 300);
                });

                previousButton.addEventListener('click', function () {
                    if (currentStudentPage > 1) {
                        loadStudents(currentStudentPage - 1);
                    }
                });

                nextButton.addEventListener('click', function () {
                    if (currentStudentPage < lastStudentPage) {
                        loadStudents(currentStudentPage + 1);
                    }
                });

                loadStudents(1);
            });
        </script>
    @endpush

</x-layouts.app>
