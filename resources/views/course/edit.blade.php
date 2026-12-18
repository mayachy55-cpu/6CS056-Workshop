
<x-layouts.app title="Edit Course">

    <div class="mx-auto max-w-2xl">
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

            <h1 class="mb-6 text-2xl font-bold text-gray-900">
                Edit Course
            </h1>

            <form action="{{ route('courses.update', $course) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                @include('course._form')

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <button type="submit"
                        class="rounded-md bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition">
                        Update Course
                    </button>

                    <a href="{{ route('courses.show', $course) }}"
                        class="rounded-md border border-gray-300 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-100 transition">
                        Cancel
                    </a>
                </div>
            </form>

        </div>
    </div>

</x-layouts.app>
