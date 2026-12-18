
<x-layouts.app title="Students">

    <div class="space-y-6">

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Students</h1>
                <p class="mt-1 text-sm text-gray-500">
                    View and manage registered students.
                </p>
            </div>

            <a href="{{ route('students.create') }}"
                class="inline-flex items-center justify-center rounded-md bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 transition">
                + Create Student
            </a>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

            <div class="mb-5 max-w-md">
                <label for="student-search"
                    class="mb-2 block text-sm font-medium text-gray-700">
                    Search Students
                </label>

                <input
                    type="search"
                    id="student-search"
                    placeholder="Search by name, email or phone..."
                    class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                >
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[650px] divide-y divide-gray-200 text-left text-sm">
                    <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-600">
                        <tr>
                            <th class="px-4 py-3 font-semibold">ID</th>
                            <th class="px-4 py-3 font-semibold">Name</th>
                            <th class="px-4 py-3 font-semibold">Email</th>
                            <th class="px-4 py-3 font-semibold">Phone</th>
                            <th class="px-4 py-3 font-semibold">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="student-table-body" class="divide-y divide-gray-200 text-gray-700">
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                Loading students...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-5 flex flex-col gap-3 border-t border-gray-200 pt-4 sm:flex-row sm:items-center sm:justify-between">
                <span id="student-page" class="text-sm text-gray-600">
                    Page 1
                </span>

                <div class="flex gap-2">
                    <button type="button" id="student-previous" disabled
                        class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-40">
                        Previous
                    </button>

                    <button type="button" id="student-next" disabled
                        class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-40">
                        Next
                    </button>
                </div>
            </div>

        </div>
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
                        return '<tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td></tr>';
                    }

                    return students.map(function (student) {
                        return `
                            <tr class="hover:bg-gray-50 transition">
                                <td class="whitespace-nowrap px-4 py-3">${escapeHtml(student.id)}</td>
                                <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">${escapeHtml(student.name)}</td>
                                <td class="whitespace-nowrap px-4 py-3">${escapeHtml(student.email)}</td>
                                <td class="whitespace-nowrap px-4 py-3">${escapeHtml(student.phone)}</td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    <a class="mr-3 font-medium text-blue-600 hover:text-blue-800"
                                        href="/students/${encodeURIComponent(student.id)}">View</a>
                                    <a class="font-medium text-indigo-600 hover:text-indigo-800"
                                        href="/students/${encodeURIComponent(student.id)}/edit">Edit</a>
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
                            '<tr><td colspan="5" class="px-4 py-6 text-center text-red-600">Unable to load students. Please try again.</td></tr>';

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
