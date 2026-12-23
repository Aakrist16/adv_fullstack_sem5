<nav class="bg-gray-900 text-white shadow-md">
    <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-6 py-4 sm:flex-row">

        <a href="{{ route('students.index') }}"
           class="text-xl font-bold tracking-wide">
            Training Institute
        </a>

        <div class="flex flex-wrap items-center justify-center gap-6 text-sm font-medium">

            @guest
                <a href="{{ route('register') }}"
                   class="transition hover:text-blue-400">
                    Register
                </a>

                <a href="{{ route('login') }}"
                   class="transition hover:text-blue-400">
                    Login
                </a>
            @endguest

            @auth
                <a href="{{ route('students.index') }}"
                   class="transition hover:text-blue-400">
                    Students
                </a>

                <a href="{{ route('courses.index') }}"
                   class="transition hover:text-blue-400">
                    Courses
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="rounded-md bg-red-600 px-4 py-2 transition hover:bg-red-700">
                        Log Out
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>
