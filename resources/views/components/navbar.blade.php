
<nav>
    @guest
        <a href="{{ route('register') }}">Register</a>
        |
        <a href="{{ route('login') }}">Login</a>
    @endguest

    @auth
        <a href="{{ route('students.index') }}">Students</a>
        |
        <a href="{{ route('courses.index') }}">Courses</a>
        |

        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit">Log Out</button>
        </form>
    @endauth
</nav>
<hr>