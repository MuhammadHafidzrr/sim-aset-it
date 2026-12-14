<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIM-ASET IT</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-bulet.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #C8102E 0%, #8E0B20 45%, #F8FAFC 45%, #F8FAFC 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            background: #FFFFFF;
            border-radius: 1rem;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
            border-top: 5px solid #C8102E;
        }
        .btn-red {
            background-color: #C8102E;
            border-color: #C8102E;
            color: #FFFFFF;
        }
        .btn-red:hover {
            background-color: #9E0B22;
            border-color: #9E0B22;
            color: #FFFFFF;
        }
    </style>
</head>
<body class="p-3">
    <div class="login-card p-4 p-md-5">
        <div class="text-center mb-4">
            <img src="{{ asset('images/shuangfei-logo-red.png') }}" alt="Logo Perusahaan" class="mb-3" style="max-height: 75px; width: auto; object-fit: contain;">
            <h4 class="fw-bold text-dark mb-1">SIM-ASET IT</h4>
            <p class="text-muted small mb-0">PT. Shuangfei Electric Systems Manufacturing</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger py-2 small">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold small">Username</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                    <input type="text" name="username" class="form-control" value="{{ old('username') }}" placeholder="Masukkan username" required autofocus>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold small">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
            </div>

            <button type="submit" class="btn btn-red w-100 py-2 fw-semibold">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Sistem
            </button>
        </form>
    </div>
</body>
</html>