<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin Panel' }} | Pespra Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-body-tertiary">
    <div class="container-fluid">
        <div class="row min-vh-100">
            <aside class="col-12 col-lg-3 col-xl-2 bg-white border-end d-flex flex-column p-3">
                <div class="d-flex align-items-center gap-2 mb-4 px-2">
                    <img src="{{ asset('images/logo-pespra.png') }}" alt="Logo Pespra" style="height: 34px; width: auto;">
                    <div>
                        <h5 class="mb-0">Pespra</h5>
                        <small class="text-secondary">Facility Reporting</small>
                    </div>
                </div>

                <small class="text-secondary fw-semibold px-2 mb-2">MAIN MENU</small>
                <nav class="nav nav-pills flex-column gap-2 mb-4">
                    <a class="nav-link {{ ($activeMenu ?? '') === 'dashboard' ? 'active' : 'text-dark' }}" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-grid me-2"></i> Dashboard
                    </a>
                    <a class="nav-link {{ ($activeMenu ?? '') === 'aspirations' ? 'active' : 'text-dark' }}" href="{{ route('admin.aspirations.index') }}">
                        <i class="bi bi-chat-left-text me-2"></i> Aspirasi Siswa
                    </a>
                    <a class="nav-link {{ ($activeMenu ?? '') === 'categories' ? 'active' : 'text-dark' }}" href="{{ route('admin.categories.index') }}">
                        <i class="bi bi-tag me-2"></i> Kategori
                    </a>
                    <a class="nav-link {{ ($activeMenu ?? '') === 'students' ? 'active' : 'text-dark' }}" href="{{ route('admin.students.index') }}">
                        <i class="bi bi-people me-2"></i> Manajemen Siswa
                    </a>
                </nav>

                <div class="mt-auto">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-link text-danger text-decoration-none p-0">
                            <i class="bi bi-box-arrow-right me-2"></i> Sign Out
                        </button>
                    </form>
                </div>
            </aside>

            <div class="col-12 col-lg-9 col-xl-10 p-0">
                <header class="bg-white border-bottom px-4 py-3 d-flex align-items-center justify-content-between gap-3">
                    <div class="input-group" style="max-width: 420px;">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input class="form-control" value="{{ $headerSearch ?? '' }}" placeholder="{{ $headerSearchPlaceholder ?? 'Search reports or students...' }}" readonly>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <button class="btn btn-light"><i class="bi bi-bell-fill"></i></button>
                        <div class="text-end">
                            <div class="fw-semibold">{{ $adminUser->name ?? 'Admin' }}</div>
                            <small class="text-secondary">Super Admin</small>
                        </div>
                        <span class="badge text-bg-warning rounded-circle p-3"><i class="bi bi-person-fill"></i></span>
                    </div>
                </header>

                <main class="p-3 p-md-4 p-xl-5">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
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
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
