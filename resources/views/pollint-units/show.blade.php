@extends('layout.app-layout')

@section('title', 'Show Polling Unit | Bincom Election Result System')

@section('content')

<div class="container">

    <h2>

        {{ $pollingUnit->polling_unit_name }}

    </h2>

    <p>

        Polling Unit Number:

        <strong>

            {{ $pollingUnit->polling_unit_number }}

        </strong>

    </p>

    <div class="d-flex justify-content-between align-items-center mb-3">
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

    <table class="table table-striped">

        <thead>

        <tr>

            <th>#</th>

            <th>Party</th>

            <th>Score</th>

        </tr>

        </thead>

        <tbody>

        @foreach($results as $result)

            <tr>

                <td>{{ $results->firstItem() + $loop->index }}</td>

                <td>{{ $result->party_abbreviation }}</td>

                <td>{{ number_format($result->party_score) }}</td>

            </tr>

        @endforeach

        </tbody>

    </table>


    <div class="mt-4">

        {{ $results->links() }}

    </div>

</div>

@endsection