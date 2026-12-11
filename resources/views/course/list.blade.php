
<x-layouts.app title="Courses">

    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}" class="btn">Create Course</a>

    <div class="form-group">
        <label for="course-search">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
        >
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>

                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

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
                        <tr>
                            <td>${escapeHtml(course.id)}</td>
                            <td>${escapeHtml(course.name)}</td>
                            <td>${escapeHtml(course.duration)} weeks</td>
                            <td>${Number(course.fee).toFixed(2)}</td>
                            <td>${escapeHtml(course.difficulty)}</td>
                            <td>${course.is_active ? 'Yes' : 'No'}</td>
                            <td>
                                <a href="/courses/${encodeURIComponent(course.id)}">View</a>
                                <a href="/courses/${encodeURIComponent(course.id)}/edit">Edit</a>

                                <form action="/courses/${encodeURIComponent(course.id)}"
                                      method="POST"
                                      style="display:inline"
                                      onsubmit="return confirm('Delete this course?')">
                                    <input type="hidden" name="_token" value="${token}">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit">Delete</button>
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
                            : '<tr><td colspan="7">No courses found.</td></tr>';

                    } catch (error) {
                        if (error.name === 'AbortError') {
                            return;
                        }

                        resultsBody.innerHTML =
                            '<tr><td colspan="7">Unable to load courses. Please try again.</td></tr>';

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
