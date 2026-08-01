@extends('layout.app-layout')

@section('title', 'Polling Units | Bincom Election Result System')

@section('content')

<div class="container">

    <h2 class="mb-4">
        Polling Units
    </h2>

        <div class="d-flex justify-content-between align-items-center mb-3">

            <a
                href="{{ route('polling-units.create') }}"
                class="btn btn-primary">

                Add New Polling Unit Result

            </a>
            
        <form method="GET">

            <select
                name="per_page"
                class="form-select"
                onchange="this.form.submit()">

                @foreach([5,10,20,50,100,150,200,250] as $size)

                    <option
                        value="{{ $size }}"
                        {{ $perPage == $size ? 'selected' : '' }}>

                        {{ $size }} per page

                    </option>

                @endforeach

            </select>

        </form>

    </div>
    
    <div class="table-responsive">

        <table class="table table-bordered table-hover">

            <thead>

                <tr>

                    <th>#</th>

                    <th>Polling Unit</th>

                    <th>Number</th>

                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

            @foreach($pollingUnits as $pollingUnit)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $pollingUnit->polling_unit_name }}</td>

                    <td>{{ $pollingUnit->polling_unit_number }}</td>

                    <td>

                        <a
                            href="{{ route('polling-units.show',$pollingUnit->uniqueid) }}"
                            class="btn btn-primary btn-sm">
                                <i class="bi bi-eye-fill me-2"></i>
                            View Result

                        </a>

                    </td>

                </tr>

            @endforeach

            </tbody>

        </table>

    </div>

    <div class="mt-4">

        {{ $pollingUnits->links() }}

    </div>

</div>

@endsection