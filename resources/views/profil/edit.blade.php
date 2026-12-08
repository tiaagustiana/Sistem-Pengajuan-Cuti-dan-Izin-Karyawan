@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Data Diri</h5>

                    <dl class="row mb-0">
                        <dt class="col-sm-4">NIK</dt>
                        <dd class="col-sm-8">{{ $user->employee_no }}</dd>

                        <dt class="col-sm-4">Email</dt>
                        <dd class="col-sm-8">{{ $user->email }}</dd>

                        <dt class="col-sm-4">Departemen</dt>
                        <dd class="col-sm-8">{{ $user->department?->name ?? '-' }}</dd>

                        <dt class="col-sm-4">Jabatan</dt>
                        <dd class="col-sm-8">{{ $user->position ?: '-' }}</dd>

                        <dt class="col-sm-4">Tanggal Masuk</dt>
                        <dd class="col-sm-8">{{ $user->hire_date?->translatedFormat('d F Y') ?? '-' }}</dd>
                    </dl>
                    <small class="text-muted d-block mt-2">
                        <strong class="text-danger">*</strong>
                        Data di atas dikelola oleh HRD.
                    </small>

                    <hr>

                    <form method="POST" action="{{ route('profil.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="name">Nama</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                                class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group">
                            <label for="phone">Nomor Telepon</label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}"
                                class="form-control @error('phone') is-invalid @enderror" required>
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12 d-flex justify-content-between">
                            <a href="{{ route('dashboard') }}">
                                <button type="button" class="btn btn-secondary">Kembali</button>
                            </a>
                            <button type="submit" class="btn btn-info">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Ganti Password</h5>

                    <form method="POST" action="{{ route('profil.password') }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="current_password">Password Saat Ini</label>
                            <div class="input-group">
                                <input type="password" name="current_password" id="current_password"
                                    class="form-control @error('current_password') is-invalid @enderror" required>
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button"
                                        data-toggle-password="current_password" title="Tampilkan password"
                                        aria-label="Tampilkan password" aria-controls="current_password"
                                        aria-pressed="false">
                                        <i class="mdi mdi-eye-off" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                            @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group">
                            <label for="password">Password Baru</label>
                            <div class="input-group">
                                <input type="password" name="password" id="password"
                                    class="form-control @error('password') is-invalid @enderror" required>
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button"
                                        data-toggle-password="password" title="Tampilkan password"
                                        aria-label="Tampilkan password" aria-controls="password" aria-pressed="false">
                                        <i class="mdi mdi-eye-off" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                            <small class="form-text text-muted">Minimal 8 karakter, mengandung huruf dan angka.</small>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation">Konfirmasi Password Baru</label>
                            <div class="input-group">
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    class="form-control" required>
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button"
                                        data-toggle-password="password_confirmation" title="Tampilkan password"
                                        aria-label="Tampilkan password" aria-controls="password_confirmation"
                                        aria-pressed="false">
                                        <i class="mdi mdi-eye-off" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 d-flex justify-content-end">
                            <button type="submit" class="btn btn-warning">Ganti Password</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
            const passwordInput = document.getElementById(button.dataset.togglePassword);
            const eyeIcon = button.querySelector('i');

            button.addEventListener('click', function () {
                const isVisible = passwordInput.type === 'text';
                const label = isVisible ? 'Tampilkan password' : 'Sembunyikan password';

                passwordInput.type = isVisible ? 'password' : 'text';
                eyeIcon.classList.toggle('mdi-eye-off', isVisible);
                eyeIcon.classList.toggle('mdi-eye', !isVisible);
                button.title = label;
                button.setAttribute('aria-label', label);
                button.setAttribute('aria-pressed', String(!isVisible));
            });
        });
    </script>
@endpush
