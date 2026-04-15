<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siswa | Pespra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #eef1f5; }
        .login-card { border-radius: 18px; border: 1px solid #e5e7eb; box-shadow: 0 10px 28px rgba(15, 23, 42, 0.08); }
        .tab-link { color: #64748b; text-decoration: none; font-weight: 600; }
        .tab-link.active { color: #0d6efd; border-bottom: 3px solid #0d6efd; padding-bottom: .7rem; }
        .tab-link.inactive { border-bottom: 3px solid transparent; padding-bottom: .7rem; }
        .input-wrap { background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 12px; }
        .input-wrap .form-control { border: 0; background: transparent; box-shadow: none; }
    </style>
</head>
<body>
    <main class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
        <div class="card login-card w-100" style="max-width: 640px;">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <h3 class="fw-bold mb-0"><i class="bi bi-asterisk text-primary me-2"></i>Pespra</h3>
                </div>

                <h1 class="fw-bold mb-2">Welcome Back</h1>
                <p class="text-secondary fs-4 mb-4">Please enter your details to access your dashboard.</p>

                <div class="d-flex justify-content-around border-bottom mb-4">
                    <a href="{{ route('siswa.login.form') }}" class="tab-link active">Siswa</a>
                    <a href="{{ route('admin.login.form') }}" class="tab-link inactive">Admin</a>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('siswa.login') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="nisn" class="form-label fw-semibold">NISN</label>
                        <div class="input-wrap d-flex align-items-center px-3">
                            <i class="bi bi-person-vcard text-secondary"></i>
                            <input id="nisn" name="nisn" type="text" class="form-control py-3" placeholder="Enter your NISN" value="{{ old('nisn') }}" required autofocus>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <div class="input-wrap d-flex align-items-center px-3">
                            <i class="bi bi-lock text-secondary"></i>
                            <input id="password" name="password" type="password" class="form-control py-3" placeholder="Enter your password" required>
                            <button class="btn btn-sm text-secondary border-0" type="button" onclick="togglePassword('password', this)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-3 fw-semibold fs-5">Log In</button>
                </form>
            </div>
        </div>
    </main>

    <script>
        function togglePassword(id, button) {
            const input = document.getElementById(id);
            const icon = button.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'bi bi-eye-slash';
                return;
            }
            input.type = 'password';
            icon.className = 'bi bi-eye';
        }
    </script>
</body>
</html>
