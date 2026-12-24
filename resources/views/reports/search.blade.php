@extends('layouts.report')
@section('title', 'Search Report')

@section('report')
    <form method="GET" action="{{ route('reports.search') }}" class="d-flex gap-2 mb-4 d-print-none" role="search">
        <input type="search" name="search" value="{{ $text }}" class="form-control" placeholder="Name, batch or code" aria-label="Name, batch or code">
        <button class="btn btn-primary">Search</button>
    </form>

    @if ($text !== '')
        <h2 class="h4">Medicines matching “{{ $text }}”</h2>
        @include('reports.medicine_rows', ['empty' => 'No medicines found.'])

        <h2 class="h4 mt-4">Items matching “{{ $text }}”</h2>
        @include('reports.inventory_rows', ['empty' => 'No items found.'])
    @endif
@endsection
