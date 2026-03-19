<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Mechanics')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/theme.css'])
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        {{-- Fallback for environments without npm/vite: use prebuilt public/css/theme.css --}}
        <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    @endif
</head>
<body>
<div class="d-flex">
    <aside class="sidebar p-3 d-none d-md-block" style="width:240px">
        <div class="mb-4">
            <a href="{{ url('/') }}" class="d-flex align-items-center text-decoration-none text-white brand">
                <i class="bi bi-tools me-2"></i> Mechanics
            </a>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link py-2" href="{{ route('customers.index') }}"><span class="nav-icon"><i class="bi bi-people-fill"></i></span> Customers</a>
            <a class="nav-link py-2" href="{{ route('vehicles.index') }}"><span class="nav-icon"><i class="bi bi-car-front-fill"></i></span> Vehicles</a>
            <a class="nav-link py-2" href="{{ route('service-orders.index') }}"><span class="nav-icon"><i class="bi bi-journal-check"></i></span> Service Orders</a>
            <a class="nav-link py-2" href="{{ route('services.index') }}"><span class="nav-icon"><i class="bi bi-gear-fill"></i></span> Services</a>
            <a class="nav-link py-2" href="{{ route('products.index') }}"><span class="nav-icon"><i class="bi bi-box-seam"></i></span> Products</a>
        </nav>
    </aside>

    <div class="flex-fill">
        <header class="topbar p-2 d-flex justify-content-between align-items-center">
            <div class="container-fluid d-flex align-items-center">
                <button class="btn btn-sm btn-outline-secondary d-md-none me-2" id="menuToggle"><i class="bi bi-list"></i></button>
                <h4 class="mb-0">@yield('title')</h4>
                <div class="ms-auto text-end">
                    <small class="text-muted">Logged in as <strong>{{ auth()->user()->name ?? 'Guest' }}</strong></small>
                </div>
            </div>
        </header>

        <main class="p-4 container-fluid">
            @if(session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>

<script>
    // simple toggle for mobile
    document.getElementById('menuToggle')?.addEventListener('click', function(){
        const sb = document.querySelector('.sidebar');
        if (sb) sb.classList.toggle('d-none');
    });
</script>
</script>

@stack('scripts')

</body>
</html>
