<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Pharmacy System</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark d-print-none">
    <div class="container gap-2">
        <span class="navbar-brand">Pharmacy System</span>

        @auth
            <div class="d-flex flex-wrap gap-2 me-auto">
                @foreach (['medicines' => ['Medicines', 'medicines.index'], 'inventories' => ['Inventory', 'inventories.index'], 'reports' => ['Reports', 'reports.medicines']] as $section => [$label, $route])
                    <a href="{{ route($route) }}" class="btn {{ request()->routeIs("$section.*") ? 'btn-light' : 'btn-outline-light' }}">{{ $label }}</a>
                @endforeach
            </div>
            <form action="{{ route('logout') }}" method="POST" class="d-flex align-items-center gap-3">
                @csrf
                <span class="text-light">{{ auth()->user()->name }}</span>
                <button class="btn btn-outline-light">Log out</button>
            </form>
        @endauth
    </div>
</nav>

<main class="container my-4">
    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    @yield('content')
</main>

</body>
</html>
