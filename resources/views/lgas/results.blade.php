@extends('layout.app-layout')

@section('title', 'LGA Results | Bincom Election Result System')

@section('content')

<div class="card">

    <div class="card-header bg-success text-white">
        <h4 class="mb-0">
            Summed Polling Unit Results by Local Government
        </h4>
    </div>

    <div class="card-body">

        <form method="GET" action="{{ route('lga-results.index') }}">

            <div class="row">

                <div class="col-md-8 mb-3">

                    <label class="form-label">
                        Select Local Government
                    </label>

                    <select
                        name="lga"
                        class="form-select"
                        required>

                        <option value="">
                            -- Select Local Government --
                        </option>

                        @foreach($lgas as $lga)

                            <option
                                value="{{ $lga->lga_id }}"
                                {{ request('lga') == $lga->lga_id ? 'selected' : '' }}>

                                {{ $lga->lga_name }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-4 d-flex align-items-end">

                    <button
                        class="btn btn-success w-100">

                        Show Results

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

@if($results->count())

<div class="card mt-4">

    <div class="card-header">

        <strong>Election Results</strong>

    </div>

    <div class="card-body">

        @if($selectedLga)
            <div class="alert alert-info">
                <strong>Selected LGA:</strong> {{ $selectedLga->lga_name }}
            </div>
        @endif

        <table class="table table-striped table-bordered">

            <thead class="table-dark">

            <tr>

                <th>#</th>

                <th>Party</th>

                <th>Total Votes</th>

            </tr>

            </thead>

            <tbody>

            @php

                $grandTotal = 0;

            @endphp

            @foreach($results as $index => $result)

                @php

                    $grandTotal += $result->total_score;

                @endphp

                <tr>

                    <td>{{ $index + 1 }}</td>

                    <td>{{ $result->party_abbreviation }}</td>

                    <td>{{ number_format($result->total_score) }}</td>

                </tr>

            @endforeach

            </tbody>

            <tfoot>

            <tr class="table-primary">

                <th colspan="2" class="text-end text-center">
                    Grand Total
                </th>

                <th>{{ number_format($grandTotal) }}</th>

            </tr>

            </tfoot>

        </table>

    </div>

</div>

@endif

@endsection