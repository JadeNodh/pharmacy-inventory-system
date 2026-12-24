@extends('layouts.app')
@section('title', $medicine->exists ? 'Edit Medicine' : 'Add Medicine')

@section('content')
    <div style="max-width: 560px">
        <h1 class="h2 mb-4">@yield('title')</h1>

        <form action="{{ $medicine->exists ? route('medicines.update', $medicine) : route('medicines.store') }}" method="POST">
            @csrf
            @if ($medicine->exists) @method('PUT') @endif

            <x-field name="medicine_name" label="Medicine name" :value="$medicine->medicine_name" maxlength="255" />
            <x-field name="category" label="Category" :value="$medicine->category" maxlength="255" />
            <x-field name="batch_number" label="Batch number" :value="$medicine->batch_number" maxlength="255" />
            <x-field name="expiry_date" label="Expiry date" type="date" :value="$medicine->expiry_date?->toDateString()" />
            <x-field name="quantity" label="Quantity" type="number" min="0" max="1000000" :value="$medicine->quantity" />
            <x-field name="unit_price" label="Unit price (LKR)" type="number" min="0" step="0.01" :value="$medicine->unit_price" />

            <button class="btn btn-success">Save</button>
            <a href="{{ route('medicines.index') }}" class="btn btn-link">Cancel</a>
        </form>
    </div>
@endsection
