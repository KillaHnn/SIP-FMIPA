<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Register</title>

    {{-- Bootstrap 5 CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        html, body {
            margin: 0;
            padding: 0;
            height: 100%;
            overflow: hidden;
        }

        .login-image {
            background: url('{{ asset("Gedung_SSDMI.jpeg") }}') no-repeat center center;
            background-size: cover;
            width: 70%;
            height: 100%;
        }

        .form-section {
            background: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            width: 30%;
            height: 100%;
            overflow-y: auto;
        }

        .btn-primary {
            background: #211C84;
            border: none;
        }

        .logos img {
            height: 80px;
            margin: 0 10px;
        }

        .logos p {
            margin-top: 10px;
            font-weight: bold;
            color: #6e00ff;
        }

        @media (max-width: 768px) {
            .login-image {
                display: none;
            }

            .form-section {
                width: 100%;
                padding: 1.5rem;
            }

            .logos img {
                height: 40px;
            }
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row vh-100">
            <!-- Gambar Kiri -->
            <div class="col-md-6 d-none d-md-block login-image"></div>

            <!-- Form Register -->
            <div class="col-md-6 d-flex align-items-center justify-content-center form-section">
                <div class="w-100" style="max-width: 450px;">
                    <div class="logos text-center mb-4">
                        <a href="{{ route('welcome') }}"><img src="{{ asset('images/ipb.png') }}" alt="IPB Logo"></a>
                        <a href="{{ route('welcome') }}"><img src="{{ asset('images/SSDMI.png') }}" alt="SSDMI Logo"></a>
                        <p>Fast Forward Future</p>
                    </div>

                    <div class="signup-form">
                        <h3 class="mb-3">Sign Up</h3>
                        <p>Already have an account yet? <a href="{{ route('login') }}">Login</a></p>

                        <form method="POST" action="{{ url('/register') }}">
                            @csrf

                            @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif

                            <div class="mb-3">
                                <label for="role" class="form-label">Daftar Sebagai:</label>
                                <select name="role" id="role" class="form-select" onchange="toggleFields(this.value)" required>
                                    <option value="">-- Pilih Role --</option>
                                    <option value="user">Mahasiswa</option>
                                    <option value="admin">Admin</option>
                                    <option value="fakultas">Fakultas</option>
                                    <option value="departemen">Departemen</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="name" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="name" name="name" required value="{{ old('name') }}">
                            </div>

                            <div class="mb-3" id="usernameField" style="display: none;">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" value="{{ old('username') }}">
                            </div>

                            <div class="mb-3" id="emailField">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" required value="{{ old('email') }}">
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>

                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                            </div>

                            <div>
                            </div>

                            <img src="{{ captcha_src() }}" alt="captcha" class="captcha-img mb-2">
                            <input type="text" name="captcha" class="form-control @error('captcha') is-invalid @enderror mb-3" placeholder="Please Insert Captcha">
                            @error('captcha')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <button type="submit" class="btn btn-primary w-100">Daftar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleFields(role) {
            const usernameField = document.getElementById('usernameField');
            const emailField = document.getElementById('emailField');

            if (role === 'admin' || role === 'fakultas' || role === 'departemen') {
                usernameField.style.display = 'block';
                emailField.style.display = 'none';
            } else {
                usernameField.style.display = 'none';
                emailField.style.display = 'block';
            }
        }

        window.onload = function() {
            toggleFields(document.getElementById('role').value);
        }
    </script>
</body>

</html>
