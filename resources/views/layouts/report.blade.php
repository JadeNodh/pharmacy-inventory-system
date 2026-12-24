@extends('layouts.app')

@section('content')
    <h1 class="h2">@yield('title')</h1>

    <nav class="d-flex flex-wrap gap-2 my-3 d-print-none" aria-label="Reports">
        @foreach (['medicines' => 'All Medicines', 'expiry' => 'Expiry', 'lowstock' => 'Low Stock', 'inventory' => 'Inventory', 'search' => 'Search'] as $name => $label)
            <a href="{{ route("reports.$name") }}" class="btn {{ request()->routeIs("reports.$name") ? 'btn-dark' : 'btn-outline-dark' }}">{{ $label }}</a>
        @endforeach
        <button type="button" class="btn btn-link ms-auto" onclick="window.print()">Print</button>
    </nav>

    @yield('report')
@endsection
