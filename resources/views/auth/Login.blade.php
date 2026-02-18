<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login</title>

    {{-- Bootstrap 5 CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body,
        html {
            margin: 0;
            padding: 0;
            height: 100%;
            overflow: hidden;
        }

        .login-image {
            background: url("{{ asset('images/Gedung_SSDMI.jpeg') }}") no-repeat center center;
            background-size: cover;
            width: 75%;
            height: 100%;
        }

        .form-section {
            background: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            width: 25%;
            height: 100%;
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
            <div class="col-md-6 d-none d-md-block login-image">
            </div>

            <!-- Form Kanan -->
            <div class="col-md-6 d-flex align-items-center justify-content-center form-section">
                <div class="w-100" style="max-width: 450px;">
                    <div class="logos text-center mb-4">
                        <a href="{{ route('welcome') }}"><img src="{{ asset('images/SSDMI.png') }}" alt="SSDMI Logo"></a>
                    </div>

                    <h3 class="mb-3">Login</h3>
                    <p>Don't have an account yet? <a href="{{ route('register') }}">Sign Up</a></p>

                    <form method="POST" action="{{ url('/login') }}">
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
                            <label for="role" class="form-label">Login Sebagai:</label>
                            <select name="role" id="role" class="form-select" onchange="toggleLoginFields(this.value)" required>
                                <option value="user">Mahasiswa</option>
                                <option value="admin">Admin</option>
                                <option value="fakultas">Sekolah</option>
                                <option value="departemen">Prodi</option>
                            </select>
                        </div>

                        <div class="mb-3" id="usernameField" style="display: none;">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control @error('username') is-invalid @enderror" name="username">
                            @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3" id="emailField">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" name="email" value="{{ old('email') }}">
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" name="password">
                        </div>

			<div>
			</div>

                        <img src="{{ captcha_src() }}" alt="captcha" class="captcha-img">
                        <input type="text" name="captcha" class="form-control @error('captcha') is-invalid @enderror mb-3" placeholder="Please insert captcha">
                        @error('captcha')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <button type="submit" class="btn btn-primary w-100">LOGIN</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleLoginFields(role) {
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
            toggleLoginFields(document.getElementById('role').value);
        }
    </script>
</body>

</html>
