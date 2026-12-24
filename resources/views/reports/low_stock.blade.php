@extends('layouts.report')
@section('title', 'Low Stock Report')

@section('report')
    <h2 class="h4">Medicines with fewer than {{ App\Models\Medicine::LOW_STOCK_BELOW }} left</h2>
    @include('reports.medicine_rows', ['empty' => 'No medicines are low.'])

    <h2 class="h4 mt-4">Items at or below their reorder level</h2>
    @include('reports.inventory_rows', ['empty' => 'No items are low.'])
@endsection
