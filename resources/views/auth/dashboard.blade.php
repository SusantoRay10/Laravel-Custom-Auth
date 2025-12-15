<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Custom Auth</title>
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
                <div class="col-md-8 col-lg-6">

                    <div class="card shadow-sm">
                        <div class="card-header d-flex justify-content-between align-items-center fw-bold">
                            <span>Dashboard</span>

                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm">
                                    Logout
                                </button>
                                
                                
                                
                            </form>
                        </div>

                        <div class="card-body text-center">
                            <h4>Welcome, {{ Auth::user()->name }}!</h4>
                            <p class="text-muted mb-0">
                                This is your protected dashboard.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>

</body>

</html>
