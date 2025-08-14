<nav>
    <h1 class="logo">School System</h1>
    <ul class="custom-nav-links">
        <li class="nav-link">
            <a class="custom-button" href="{{route("students.index")}}">Students</a>
        </li>
        <li class="nav-link">
            <a class="custom-button" href="{{route("teachers.index")}}">Teachers</a>
        </li>
        <li class="nav-link">
            <a class="custom-button" href="{{route("classrooms.index")}}">Classrooms</a>
        </li>
        <li class="nav-link">
            <a class="custom-button" href="{{route("subjects.index")}}">Subjects</a>
        </li>
        @guest
            <li class="nav-link">
                <a class="custom-button" href="{{route("login")}}">Login</a>
            </li>
            <li class="nav-link">
                <a class="custom-button" href="{{route("register")}}">Register</a>
            </li>
        @endguest
        @auth
         <li class="nav-link"> 
                <form method="POST" action="{{route("logout")}}">
                    @csrf
                    <input class="logout-btn" type="submit" value="Logout">
                </form>
            </li>
        @endauth
    </ul>
</nav>
