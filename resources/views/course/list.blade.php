
<x-layouts.app title="Courses">

    <div class="space-y-6">

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Courses</h1>
                <p class="mt-1 text-sm text-gray-500">
                    View and manage available courses.
                </p>
            </div>

            <a href="{{ route('courses.create') }}"
                class="inline-flex items-center justify-center rounded-md bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 transition">
                + Create Course
            </a>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

            <div class="mb-5 max-w-md">
                <label for="course-search"
                    class="mb-2 block text-sm font-medium text-gray-700">
                    Search Courses
                </label>

                <input
                    type="search"
                    id="course-search"
                    placeholder="Search by course name..."
                    class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                >
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[850px] divide-y divide-gray-200 text-left text-sm">
                    <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-600">
                        <tr>
                            <th class="px-4 py-3 font-semibold">ID</th>
                            <th class="px-4 py-3 font-semibold">Name</th>
                            <th class="px-4 py-3 font-semibold">Duration</th>
                            <th class="px-4 py-3 font-semibold">Fee</th>
                            <th class="px-4 py-3 font-semibold">Difficulty</th>
                            <th class="px-4 py-3 font-semibold">Active</th>
                            <th class="px-4 py-3 font-semibold">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="course-results" class="divide-y divide-gray-200 text-gray-700">
                        @forelse($courses as $course)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="whitespace-nowrap px-4 py-3">{{ $course->id }}</td>
                                <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                                <td class="whitespace-nowrap px-4 py-3">{{ $course->duration }} weeks</td>
                                <td class="whitespace-nowrap px-4 py-3">{{ number_format($course->fee, 2) }}</td>
                                <td class="whitespace-nowrap px-4 py-3">{{ $course->difficulty }}</td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    {{ $course->is_active ? 'Yes' : 'No' }}
                                </td>

                                <td class="whitespace-nowrap px-4 py-3">
                                    <a class="mr-2 font-medium text-blue-600 hover:text-blue-800"
                                        href="{{ route('courses.show', $course) }}">View</a>

                                    <a class="mr-2 font-medium text-indigo-600 hover:text-indigo-800"
                                        href="{{ route('courses.edit', $course) }}">Edit</a>

                                    <x-delete-form :action="route('courses.destroy', $course)" />
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                    No courses found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const searchInput = document.getElementById('course-search');
                const resultsBody = document.getElementById('course-results');
                const searchUrl = "{{ route('courses.search') }}";

                let debounceTimer;
                let controller = null;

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

                function buildTableRow(course) {
                    const token = document.querySelector(
                        'meta[name="csrf-token"]'
                    ).content;

                    return `
                        <tr class="hover:bg-gray-50 transition">
                            <td class="whitespace-nowrap px-4 py-3">${escapeHtml(course.id)}</td>
                            <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">${escapeHtml(course.name)}</td>
                            <td class="whitespace-nowrap px-4 py-3">${escapeHtml(course.duration)} weeks</td>
                            <td class="whitespace-nowrap px-4 py-3">${Number(course.fee).toFixed(2)}</td>
                            <td class="whitespace-nowrap px-4 py-3">${escapeHtml(course.difficulty)}</td>
                            <td class="whitespace-nowrap px-4 py-3">${course.is_active ? 'Yes' : 'No'}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <a class="mr-2 font-medium text-blue-600 hover:text-blue-800"
                                    href="/courses/${encodeURIComponent(course.id)}">View</a>

                                <a class="mr-2 font-medium text-indigo-600 hover:text-indigo-800"
                                    href="/courses/${encodeURIComponent(course.id)}/edit">Edit</a>

                                <form action="/courses/${encodeURIComponent(course.id)}"
                                      method="POST"
                                      class="inline"
                                      onsubmit="return confirm('Delete this course?')">
                                    <input type="hidden" name="_token" value="${token}">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit"
                                        class="font-medium text-red-600 hover:text-red-800">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    `;
                }

                async function searchCourses(search) {
                    if (controller) {
                        controller.abort();
                    }

                    controller = new AbortController();

                    const params = new URLSearchParams({ search });

                    try {
                        const response = await fetch(`${searchUrl}?${params}`, {
                            headers: {
                                'Accept': 'application/json'
                            },
                            signal: controller.signal
                        });

                        if (!response.ok) {
                            throw new Error('Unable to search courses.');
                        }

                        const courses = await response.json();

                        resultsBody.innerHTML = courses.length
                            ? courses.map(buildTableRow).join('')
                            : '<tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>';

                    } catch (error) {
                        if (error.name === 'AbortError') {
                            return;
                        }

                        resultsBody.innerHTML =
                            '<tr><td colspan="7" class="px-4 py-6 text-center text-red-600">Unable to load courses. Please try again.</td></tr>';

                        console.error(error);
                    }
                }

                searchInput.addEventListener('input', function () {
                    clearTimeout(debounceTimer);

                    debounceTimer = setTimeout(function () {
                        searchCourses(searchInput.value.trim());
                    }, 300);
                });
            });
        </script>
    @endpush

</x-layouts.app>
