<x-layouts.app title="Student Details">

    <div class="mx-auto max-w-3xl">

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

            <div class="mb-6 border-b border-gray-200 pb-4">
                <h1 class="text-2xl font-bold text-gray-900">
                    Student Details
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    View complete information about this student.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                <div>
                    <p class="text-sm font-medium text-gray-500">Student ID</p>
                    <p class="mt-1 font-semibold text-gray-900">{{ $student->id }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Full Name</p>
                    <p class="mt-1 font-semibold text-gray-900">{{ $student->name }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Email</p>
                    <p class="mt-1 text-gray-900">{{ $student->email }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Phone</p>
                    <p class="mt-1 text-gray-900">{{ $student->phone }}</p>
                </div>

                <div class="sm:col-span-2">
                    <p class="text-sm font-medium text-gray-500">Address</p>
                    <p class="mt-1 text-gray-900">{{ $student->address }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Date of Birth</p>
                    <p class="mt-1 text-gray-900">{{ $student->date_of_birth }}</p>
                </div>

            </div>

            <div class="mt-8 border-t border-gray-200 pt-5">
                <a href="/students"
                    class="inline-block rounded-md border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-100">
                    Back to Students
                </a>
            </div>

        </div>
    </div>

</x-layouts.app>