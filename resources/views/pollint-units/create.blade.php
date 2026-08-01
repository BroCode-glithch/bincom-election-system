@extends('layout.app-layout')

@section('title', 'Create Polling Unit | Bincom Election Result System')

@section('content')

<h2>Add New Polling Unit Result</h2>

<form action="{{ route('polling-units.store') }}" method="POST">

    @csrf

    <div class="mb-3">
        <label>LGA</label>

        <select id='lga' name="lga_id" class="form-control">
            <option>Select LGA</option>

            @foreach($lgas as $lga)

                <option value="{{ $lga->lga_id }}">
                    {{ $lga->lga_name }}
                </option>

            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Ward</label>

        <select id="ward" name="ward_id" class="form-control">

            <option>Select Ward</option>

        </select>

    </div>

    <div class="mb-3">
        <label>Polling Unit Number</label>

        <input
            type="text"
            name="polling_unit_number"
            class="form-control">
    </div>

    <div class="mb-3">
        <label>Polling Unit Name</label>

        <input
            type="text"
            name="polling_unit_name"
            class="form-control">
    </div>


    <h4>Party Scores</h4>

@foreach($parties as $party)

<div class="row mb-2">

    <div class="col-md-4">

        <strong>{{ $party->partyname }} ({{ $party->partyid }})</strong>

    </div>

    <div class="col-md-8">

        <input
            type="number"
            name="scores[{{ $party->partyid }}]"
            value="0"
            class="form-control">

    </div>

</div>

@endforeach


<button class="btn btn-primary">
    Save Results
</button>

</form>

@endsection

@section('script')

<script>
document.getElementById('lga').addEventListener('change', function () {

    const lgaId = this.value;
    const wardSelect = document.getElementById('ward');

    wardSelect.innerHTML = '<option>Loading...</option>';

    fetch(`/lgas/${lgaId}/wards`)
        .then(response => response.json())
        .then(wards => {

            wardSelect.innerHTML = '<option value="">Select Ward</option>';

            wards.forEach(ward => {

                wardSelect.innerHTML += `
                    <option value="${ward.ward_id}">
                        ${ward.ward_name}
                    </option>
                `;

            });

        });
});
</script>

@endsection