
<x-layouts.app title="Course Details">

    <div class="mx-auto max-w-3xl">

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

            <div class="mb-6 border-b border-gray-200 pb-4">
                <h1 class="text-2xl font-bold text-gray-900">
                    Course Details
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    View complete information about this course.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                <div>
                    <p class="text-sm font-medium text-gray-500">Course ID</p>
                    <p class="mt-1 font-semibold text-gray-900">{{ $course->id }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Course Name</p>
                    <p class="mt-1 font-semibold text-gray-900">{{ $course->name }}</p>
                </div>

                <div class="sm:col-span-2">
                    <p class="text-sm font-medium text-gray-500">Description</p>
                    <p class="mt-1 text-gray-900">{{ $course->description }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Duration</p>
                    <p class="mt-1 text-gray-900">{{ $course->duration }} weeks</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Fee</p>
                    <p class="mt-1 font-semibold text-gray-900">
                        {{ number_format($course->fee, 2) }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Difficulty</p>
                    <p class="mt-1 text-gray-900">{{ $course->difficulty }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Active Status</p>
                    <p class="mt-1 font-semibold {{ $course->is_active ? 'text-green-600' : 'text-red-600' }}">
                        {{ $course->is_active ? 'Yes' : 'No' }}
                    </p>
                </div>

            </div>

            <div class="mt-8 flex flex-wrap gap-3 border-t border-gray-200 pt-5">

                <a href="{{ route('courses.edit', $course) }}"
                    class="rounded-md bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 transition">
                    Edit Course
                </a>

                <a href="{{ route('courses.index') }}"
                    class="rounded-md border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-100 transition">
                    Back to Courses
                </a>

            </div>

        </div>
    </div>

</x-layouts.app>
