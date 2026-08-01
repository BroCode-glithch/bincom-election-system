<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Bincom Election Result System')
    </title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">

</head>
<body>

<div id="loader">

    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>

</div>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">

    <div class="container">

        <a class="navbar-brand fw-bold" href="{{ url('/') }}">
            Bincom Election System
        </a>

        <!-- Mobile Toggle Button -->
        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarMenu"
            aria-controls="navbarMenu"
            aria-expanded="false"
            aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <div class="navbar-nav ms-auto">

                <a class="nav-link" href="{{ route('polling-units.index') }}">
                    <i class="bi bi-list-ul me-1"></i>
                    Polling Units
                </a>

                <a class="nav-link" href="{{ route('lga-results.index') }}">
                    <i class="bi bi-bar-chart-fill me-1"></i>
                    LGA Results
                </a>

                <a class="nav-link" href="{{ route('polling-units.create') }}">
                    <i class="bi bi-plus-circle me-1"></i>
                    Add Result
                </a>

            </div>

        </div>

    </div>

</nav>
<div class="container py-4">

    @yield('content')

    @yield('script')

</div>

<footer>

    Bincom Election Result Management System &copy; {{ date('Y') }}

</footer>

<script src="{{ asset('assets/js/app.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: "{{ session('success') }}",
            confirmButtonText: 'View Polling Units'
        }).then(() => {
            window.location.href = "{{ route('polling-units.index') }}";
        });
    </script>
@endif

@if(session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: "{{ session('error') }}",
            confirmButtonText: 'Close'
        });
    </script>
@endif

</body>
</html>