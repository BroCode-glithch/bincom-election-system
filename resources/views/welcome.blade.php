@extends('layout.app-layout')

@section('title', 'Home | Bincom Election Result System')

@section('content')

<div class="py-5 text-center">

    <h1 class="display-5 fw-bold text-primary">
        Bincom Election Result Management System
    </h1>

    <p class="lead text-muted mt-3">
        Laravel Technical Assessment
    </p>

    <p class="text-secondary col-lg-8 mx-auto">
        This application demonstrates the implementation of the three required
        programming tasks using Laravel MVC, Eloquent ORM, MySQL and Bootstrap 5.
    </p>

</div>


<div class="row g-4">

    <!-- Question 1 -->

    <div class="col-lg-4">

        <div class="card shadow-sm border-0 h-100">

            <div class="card-body text-center p-4">

                <div class="display-4 mb-3">
                    <div class="text-primary mb-3">
                        <i class="bi bi-clipboard-data display-3"></i>
                    </div>
                </div>

                <h4 class="fw-bold">
                    Question 1
                </h4>

                <p class="text-muted">
                    Display the result of an individual polling unit together
                    with all political parties and their respective scores.
                </p>

                <span class="badge bg-success mb-3">
                    Completed
                </span>

                <div>
                    <a href="{{ route('polling-units.index') }}"
                       class="btn btn-primary w-100">

                        View Polling Units

                    </a>
                </div>

            </div>

        </div>

    </div>

    <!-- Question 2 -->

    <div class="col-lg-4">

        <div class="card shadow-sm border-0 h-100">

            <div class="card-body text-center p-4">

                <div class="display-4 mb-3">
                    <div class="text-success mb-3">
                        <i class="bi bi-bar-chart-line-fill display-3"></i>
                    </div>
                </div>

                <h4 class="fw-bold">
                    Question 2
                </h4>

                <p class="text-muted">
                    Calculate and display the summed election results of every
                    polling unit under a selected Local Government Area.
                </p>

                <span class="badge bg-success mb-3">
                    Completed
                </span>

                <div>
                    <a href="{{ route('lga-results.index') }}"
                       class="btn btn-success w-100">

                        View LGA Results

                    </a>
                </div>

            </div>

        </div>

    </div>

    <!-- Question 3 -->

    <div class="col-lg-4">

        <div class="card shadow-sm border-0 h-100">

            <div class="card-body text-center p-4">

                <div class="display-4 mb-3">
                    <div class="text-warning mb-3">
                        <i class="bi bi-plus-circle-fill display-3"></i>
                    </div>
                </div>

                <h4 class="fw-bold">
                    Question 3
                </h4>

                <p class="text-muted">
                    Create a new polling unit and record election scores for
                    all participating political parties.
                </p>

                <span class="badge bg-success mb-3">
                    Completed
                </span>

                <div>
                    <a href="{{ route('polling-units.create') }}"
                       class="btn btn-warning w-100 text-white">

                        Add New Result

                    </a>
                </div>

            </div>

        </div>

    </div>

</div>

<div class="mt-5">

    <div class="alert alert-light border">

        <h5 class="fw-bold">
            Technology Stack
        </h5>

        <div class="row mt-3">

            <div class="col-md-3">
                <i class="bi bi-check-circle-fill text-success"></i> Laravel 13
            </div>

            <div class="col-md-3">
                <i class="bi bi-check-circle-fill text-success"></i> PHP 8
            </div>

            <div class="col-md-3">
                <i class="bi bi-check-circle-fill text-success"></i> MySQL
            </div>

            <div class="col-md-3">
                <i class="bi bi-check-circle-fill text-success"></i> Bootstrap 5
            </div>

        </div>

    </div>

</div>

@endsection