<!DOCTYPE html>
<html dir="ltr" lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('templates/images/favicon-izin.png') }}">
    <title>Masuk - {{ config('app.name') }}</title>
    <link href="{{ asset('templates/dist/css/style.min.css') }}" rel="stylesheet">
</head>

<body>
    <div class="main-wrapper">
        <div class="auth-wrapper d-flex no-block justify-content-center align-items-center"
            style="background: url('{{ asset('templates/images/big/auth-bg.jpg') }}') no-repeat center center;">
            <div class="auth-box">
                <div id="loginform">
                    <div class="logo text-center">
                        <span class="db">
                            <img src="{{ asset('templates/images/logo-icon-auth.png') }}" alt="logo">
                        </span>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <form class="form-horizontal m-t-20" method="POST" action="{{ route('login.store') }}">
                                @csrf

                                @error('email')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror

                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="ti-user"></i></span>
                                    </div>
                                    <input type="email" name="email" value="{{ old('email') }}"
                                        class="form-control form-control-lg" placeholder="Email" required autofocus>
                                </div>

                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="ti-pencil"></i>
                                        </span>
                                    </div>

                                    <input type="password" name="password" id="password"
                                        class="form-control form-control-lg" placeholder="Password" required>

                                    <div class="input-group-append">
                                        <button class="btn btn-outline-secondary" type="button" id="togglePassword"
                                            data-toggle="tooltip" data-placement="top" title="Tampilkan password"
                                            aria-label="Tampilkan password" aria-pressed="false">
                                            <i class="mdi mdi-eye-off" id="eyeIcon"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="remember"
                                            name="remember">
                                        <label class="custom-control-label" for="remember">Ingat saya</label>
                                    </div>
                                </div>

                                <div class="form-group text-center">
                                    <button class="btn btn-block btn-lg btn-info" type="submit">Masuk</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Sweet Alert --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    @include('layouts.swal')
    <script>
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');
        const eyeIcon = document.getElementById('eyeIcon');

        togglePassword.addEventListener('click', function () {
            const isVisible = passwordInput.type === 'text';
            const label = isVisible ? 'Tampilkan password' : 'Sembunyikan password';

            passwordInput.type = isVisible ? 'password' : 'text';
            eyeIcon.classList.toggle('mdi-eye-off', isVisible);
            eyeIcon.classList.toggle('mdi-eye', !isVisible);
            togglePassword.title = label;
            togglePassword.setAttribute('aria-label', label);
            togglePassword.setAttribute('aria-pressed', String(!isVisible));
        });
    </script>
</body>

</html>
