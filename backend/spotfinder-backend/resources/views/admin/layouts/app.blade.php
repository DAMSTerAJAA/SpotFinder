<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') — SpotFinder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --sf-primary: #245B4A; --sf-primary-dark: #173F34; --sf-accent: #E6A34A; --sf-bg: #F7F7F4; }
        body { background: var(--sf-bg); color: #202522; }
        .sf-sidebar { background: var(--sf-primary-dark); min-height: 100vh; }
        .sf-sidebar a { color: #d9e3df; text-decoration: none; display: block; padding: .6rem .9rem; border-radius: .5rem; font-size: .94rem; }
        .sf-sidebar a:hover, .sf-sidebar a.active { background: rgba(255,255,255,.12); color: #fff; }
        .sf-brand { color: #fff; font-weight: 700; letter-spacing: .3px; }
        .btn-primary { background: var(--sf-primary); border-color: var(--sf-primary); }
        .btn-primary:hover { background: var(--sf-primary-dark); border-color: var(--sf-primary-dark); }
        .card { border: 1px solid #E3E7E3; border-radius: .9rem; }
        .table > :not(caption) > * > * { vertical-align: middle; }
        .badge-active { background: #e4f2ea; color: #1d6a48; }
        .badge-hidden { background: #fdecec; color: #a33; }
        .badge-unknown { background: #f3f4f2; color: #68716B; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <nav class="col-lg-2 sf-sidebar p-3 d-flex flex-column">
            <div class="sf-brand fs-5 mb-3">SpotFinder</div>
            <div class="small text-uppercase text-white-50 mb-2">Admin</div>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Ringkasan</a>
            <a href="{{ route('admin.places.index') }}" class="{{ request()->routeIs('admin.places.*') ? 'active' : '' }}">Tempat</a>
            <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">Kategori</a>
            <a href="{{ route('admin.facilities.index') }}" class="{{ request()->routeIs('admin.facilities.*') ? 'active' : '' }}">Fasilitas</a>
            <a href="{{ route('admin.reviews.index') }}" class="{{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">Moderasi Review</a>
            <a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">Laporan</a>
            <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Pengguna</a>
            <div class="mt-auto pt-3">
                <div class="text-white-50 small">{{ auth()->user()->name }}</div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-outline-light mt-2 w-100">Keluar</button>
                </form>
            </div>
        </nav>

        <main class="col-lg-10 px-4 py-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="h4 mb-0">@yield('heading', 'Dashboard')</h1>
                <span class="text-muted small">Admin Dashboard</span>
            </div>

            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
