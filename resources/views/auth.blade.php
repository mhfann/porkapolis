@php
$pengaturan = $pengaturan ?? \App\Models\Setting::first();
$tema = $pengaturan->tema ?? 'primary';
$logo = asset($pengaturan->logo ?? 'assets/img/logo-login/logo.png') . '?v=' . time();
@endphp
<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="icon" type="image/png" href="{{ $logo }}">
    <title>Keuangan - Login</title>

    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/main/style.css') }}">

    <!-- Custom fonts for this template-->
    <link href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/css/font.css') }}" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="{{ asset('assets/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <style>
        .login-page {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 1.5rem 1rem 3rem;
        }

        .login-logo {
            width: 170px;
            height: 170px;
            object-fit: contain;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            border-radius: .5rem;
        }

        .login-card .card-body {
            padding: 2rem 2.25rem 2.25rem;
        }

        .login-card .form-control,
        .login-card .btn-block {
            height: 46px;
        }

        .login-card .alert ul {
            margin: 0;
            padding-left: 1.1rem;
        }

        @media (max-width: 575.98px) {
            .login-logo {
                width: 150px;
                height: 150px;
            }

            .login-card .card-body {
                padding: 1.75rem 1.5rem;
            }
        }
    </style>

</head>

<body class="bg-white">
    <!-- Preloader -->
    <div class="preloader">
        <div class="spinner-border text-{{ $tema }} preloader-spinner" role="status">
        </div>
    </div>

    <div class="login-page">

        <img src="{{ $logo }}" class="login-logo" alt="Logo">

        <div class="card login-card border-0 shadow border-bottom-{{ $tema }}">
            <div class="card-body">
                <h1 class="h4 text-gray-900 text-center mb-0">Login</h1>
                <hr class="my-4">

                @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form class="user" action="{{ route('login.authenticate') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <input type="text" class="form-control" id="username" name="username"
                            value="{{ old('username') }}" placeholder="Username" aria-label="Username"
                            autocomplete="username" required autofocus>
                    </div>
                    <div class="form-group">
                        <input type="password" class="form-control" id="password" name="password"
                            placeholder="Password" aria-label="Password" autocomplete="current-password" required>
                    </div>
                    <div class="form-group mb-4">
                        <div class="custom-control custom-checkbox small">
                            <input type="checkbox" class="custom-control-input" id="customCheck"
                                onclick="togglePassword()">
                            <label class="custom-control-label" for="customCheck">Tampilkan password</label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-{{ $tema }} btn-block">Login</button>
                </form>
            </div>
        </div>

    </div>

    {{-- Custom JS --}}
    <script src="{{ asset('assets/main/script.js') }}"></script>

    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{ asset('assets/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{ asset('assets/js/sb-admin-2.min.js') }}"></script>

    <script>
        function togglePassword() {
            var input = document.getElementById('password');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>

</body>

</html>