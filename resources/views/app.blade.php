<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Custom Auth</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>




<body class="bg-light min-vh-100 d-flex flex-column">

    <!-- Navbar -->
    <nav class="navbar navbar-light bg-white shadow-sm">
        <div class="container">
            <!-- Left: Logo -->
            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
                Auth<span class="text-primary">System</span>
            </a>

            <!-- Right: Dashboard Button -->
            <a href="{{ route('dashboard') }}" class="btn btn-outline-primary">
                Dashboard
            </a>
        </div>
    </nav>

    <!-- Main Content (fills remaining height) -->
    <main class="flex-grow-1 d-flex align-items-center justify-content-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-8 text-center">


                    <h1 class="mb-4">
                        I have built a custom Login and Registration System using Laravel 12
                    </h1>

                    <p class="hero-description mb-4">
                        I have developed a custom Login and Registration System using Laravel 12.
                        The system includes secure user authentication, form validation,
                        password hashing, and session management, following Laravel best
                        practices for performance and security.
                    </p>

                    <div class="hero-buttons">
                        <a href="{{ route('login') }}" class="btn btn-primary me-2">Sign In</a>
                        <a href="{{ route('register') }}" class="btn btn-outline-primary">Sign Up</a>
                    </div>


                </div>
            </div>
        </div>
    </main>

</body>


</html>
