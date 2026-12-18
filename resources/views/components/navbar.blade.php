
<nav class="bg-gray-900 text-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-3 py-4 sm:flex-row sm:items-center sm:justify-between">

            <a href="{{ url('/') }}"
                class="text-xl font-bold tracking-wide hover:text-blue-300 transition">
                Training Institute
            </a>

            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-6">

                @auth
                    <a href="{{ route('students.index') }}"
                        class="transition hover:text-blue-300 {{ request()->routeIs('students.*') ? 'text-blue-300 font-semibold' : 'text-gray-200' }}">
                        Students
                    </a>

                    <a href="{{ route('courses.index') }}"
                        class="transition hover:text-blue-300 {{ request()->routeIs('courses.*') ? 'text-blue-300 font-semibold' : 'text-gray-200' }}">
                        Courses
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 transition">
                            Logout
                        </button>
                    </form>
                @endauth

                @guest
                    <a href="{{ route('login') }}"
                        class="transition hover:text-blue-300">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                        class="transition hover:text-blue-300">
                        Register
                    </a>
                @endguest

            </div>
        </div>
    </div>
</nav>
