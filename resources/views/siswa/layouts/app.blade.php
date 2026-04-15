<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Siswa Panel' }} | Pespra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-body-tertiary">
    <div class="container-fluid">
        <div class="row min-vh-100">
            <aside class="col-12 col-lg-3 col-xl-2 bg-white border-end p-3 d-flex flex-column">
                <div class="d-flex align-items-center gap-2 mb-4 px-2">
                    <img src="{{ asset('images/logo-pespra.png') }}" alt="Logo Pespra" style="height: 34px; width: auto;">
                    <div>
                        <h5 class="mb-0">Pespra</h5>
                        <small class="text-secondary">Facility Reporting</small>
                    </div>
                </div>

                <nav class="nav nav-pills flex-column gap-2">
                    <a class="nav-link {{ ($activeMenu ?? '') === 'dashboard' ? 'active' : 'text-dark' }}" href="{{ route('siswa.dashboard') }}">
                        <i class="bi bi-grid me-2"></i> Dashboard
                    </a>
                    <a class="nav-link {{ ($activeMenu ?? '') === 'reports' ? 'active' : 'text-dark' }}" href="{{ route('siswa.reports.index') }}">
                        <i class="bi bi-journal-text me-2"></i> My Reports
                    </a>
                    <a class="nav-link {{ ($activeMenu ?? '') === 'new-report' ? 'active' : 'text-dark' }}" href="{{ route('siswa.reports.create') }}">
                        <i class="bi bi-plus-circle me-2"></i> New Report
                    </a>
                </nav>

                <div class="mt-auto pt-4">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-link text-decoration-none text-dark p-0">
                            <i class="bi bi-box-arrow-right me-2"></i> Sign Out
                        </button>
                    </form>
                </div>
            </aside>

            <div class="col-12 col-lg-9 col-xl-10 p-0">
                <header class="bg-white border-bottom px-4 py-3 d-flex align-items-center justify-content-between">
                    <h6 class="mb-0 text-secondary">Panel Siswa</h6>
                    <div class="d-flex align-items-center gap-2">
                        <div class="text-end">
                            <div class="fw-semibold">{{ auth()->user()->name ?? 'Siswa' }}</div>
                            <small class="text-secondary">Siswa</small>
                        </div>
                        <span class="badge text-bg-warning rounded-circle p-3"><i class="bi bi-person-fill"></i></span>
                    </div>
                </header>

                <main class="p-3 p-md-4 p-xl-5">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @yield('content')
                </main>
            </div>
        </div>
    </div>
</body>
</html>
