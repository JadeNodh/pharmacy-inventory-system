@extends('layouts.app')
@section('title', 'Medicines')

@section('content')
    <h1 class="h2">Medicines</h1>
    <a href="{{ route('medicines.create') }}" class="btn btn-primary my-3">Add Medicine</a>

    <x-table :rows="$medicines" :headings="['Name', 'Category', 'Batch', 'Expiry', '#Quantity', '#Unit price (LKR)', 'Actions']" empty="No medicines yet.">
        @foreach ($medicines as $medicine)
            <tr>
                <td>{{ $medicine->medicine_name }}</td>
                <td>{{ $medicine->category }}</td>
                <td>{{ $medicine->batch_number }}</td>
                <td class="text-nowrap">{{ $medicine->expiry_date->format('j M Y') }} @include('medicines.expiry')</td>
                <td class="text-end">{{ number_format($medicine->quantity) }}</td>
                <td class="text-end">{{ number_format($medicine->unit_price, 2) }}</td>
                <td><x-actions :edit="route('medicines.edit', $medicine)" :destroy="route('medicines.destroy', $medicine)" :name="$medicine->medicine_name.', batch '.$medicine->batch_number" /></td>
            </tr>
        @endforeach
    </x-table>

    {{ $medicines->links() }}
@endsection
