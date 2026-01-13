<!DOCTYPE html>
<html>
<head>
    <title>Login | TIWS Hotel</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #f5ede3, #e9e1d8, #dcd4cb);
            font-family: 'Poppins', sans-serif;
        }

        .login-card {
            width: 380px;
            border-radius: 18px;
            border: none;
            background: #f7f2ea;
            box-shadow: 0 10px 30px rgba(0,0,0,0.12);
        }

        .hotel-icon {
            font-size: 42px;
        }

        .login-title {
            font-weight: 600;
            color: #5a4636;
        }

        .login-subtitle {
            font-size: 14px;
            color: #8c6e54;
        }

        label {
            font-size: 14px;
            font-weight: 500;
            color: #5a4636;
        }

        .form-control {
            border-radius: 10px;
        }

        .btn-hotel {
            background: linear-gradient(90deg, #8c6e54, #a78b72);
            border: none;
            border-radius: 12px;
            font-weight: 500;
        }

        .btn-hotel:hover {
            background: linear-gradient(90deg, #7a5f48, #947a63);
        }

        .footer-text {
            font-size: 12px;
            color: #8c6e54;
        }
    </style>
</head>

<body class="d-flex justify-content-center align-items-center">

<div class="card login-card p-4">

    <!-- ICON HOTEL -->
    <div class="text-center mb-2 hotel-icon">
        🏨
    </div>

    <h4 class="text-center login-title mb-1">TIWS Hotel</h4>
    <p class="text-center login-subtitle mb-4">Admin Login Panel</p>

    @if ($errors->any())
        <div class="alert alert-danger py-2">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.proses') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Username</label>
            <input
                type="text"
                name="username"
                class="form-control"
                placeholder="Masukkan username"
                required
            >
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Masukkan password"
                required
            >
        </div>

        <button class="btn btn-hotel w-100 mt-2">
            Login
        </button>
    </form>

    <div class="text-center mt-4 footer-text">
        © {{ date('Y') }} TIWS Hotel Management
    </div>

</div>

</body>
</html>
