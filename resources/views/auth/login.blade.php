<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator | MobileHub</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #171c38, #3730a3);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-card {
            background: white;
            border-radius: 24px;
            padding: 38px;
            width: 100%;
            max-width: 430px;
            box-shadow: 0 25px 70px rgba(0,0,0,.2);
        }

        .brand-icon {
            background: #4f46e5;
            color: white;
            width: 64px;
            height: 64px;
            border-radius: 18px;
            display: grid;
            place-items: center;
            font-size: 30px;
            margin: auto;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px;
        }

        .btn-login {
            background: #4f46e5;
            color: white;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
        }

        .btn-login:hover {
            background: #3730a3;
            color: white;
        }

        .back-link {
            color: #4f46e5;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="login-card m-3">

    <div class="text-center mb-4">
        <div class="brand-icon">
            <i class="bi bi-phone"></i>
        </div>

        <h2 class="fw-bold mt-3">
            Mobile<span style="color:#4f46e5">Hub</span>
        </h2>

        <p class="text-secondary">
            Administrator Login
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold" for="username">
                Username
            </label>

            <input type="text"
                   id="username"
                   name="username"
                   class="form-control"
                   value="{{ old('username') }}"
                   placeholder="Masukkan username"
                   autocomplete="username"
                   required>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold" for="password">
                Password
            </label>

            <div class="input-group">
                <input type="password"
                       id="password"
                       name="password"
                       class="form-control"
                       placeholder="Masukkan password"
                       autocomplete="current-password"
                       required>

                <button type="button"
                        class="btn btn-outline-secondary"
                        id="togglePassword"
                        aria-label="Tampilkan atau sembunyikan password">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
        </div>

        <button type="submit" class="btn btn-login w-100">
            <i class="bi bi-box-arrow-in-right me-2"></i>
            Masuk
        </button>
    </form>

    <hr class="my-4">

    <div class="text-center">
        <a href="{{ route('home') }}" class="back-link">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Website
        </a>

        <p class="small text-secondary mt-4 mb-0">
            UAS Rekayasa Web<br>
            Universitas Pamulang
        </p>
    </div>

</div>

<script>
    document.getElementById('togglePassword')
        .addEventListener('click', function () {
            const password = document.getElementById('password');
            const hidden = password.type === 'password';

            password.type = hidden ? 'text' : 'password';

            this.innerHTML = hidden
                ? '<i class="bi bi-eye-slash"></i>'
                : '<i class="bi bi-eye"></i>';
        });
</script>

</body>
</html>
