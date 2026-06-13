<!DOCTYPE html>
<html>
<head>
    <title>Blog Kami</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand" href="/">
            Blog Kami
        </a>

        <div class="navbar-nav ms-auto">

            @if(session('login'))

                <a
                    class="nav-link"
                    href="/dashboard">

                    Dashboard

                </a>

                <a
                    class="nav-link text-danger"
                    href="/logout">

                    Logout

                </a>

            @else

                <a
                    class="nav-link"
                    href="/login">

                    Login

                </a>

            @endif

        </div>

    </div>
</nav>

<div class="container mt-4 flex-grow-1">

    @yield('content')

</div>

<footer
    class="bg-dark text-white text-center p-3">

    Blog Kami © 2026

</footer>
</body>
</html>