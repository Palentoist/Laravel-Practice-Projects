<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student CRUD</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    <nav class="navbar">
        <div class="logo">Student Manager</div>
        <div class="nav-links">
            <a href="/students">Students</a>
            <a href="/students/create">Add Student</a>
        </div>
    </nav>

    <main class="container">
        @yield('content')
    </main>

</body>
</html>
