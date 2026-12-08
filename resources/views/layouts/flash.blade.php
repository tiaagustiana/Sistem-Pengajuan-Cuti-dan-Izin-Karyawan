{{-- @foreach (['success' => 'success', 'error' => 'danger', 'warning' => 'warning', 'info' => 'info'] as $key => $class)
    @if (session($key))
        <div class="alert alert-{{ $class }} alert-dismissible fade show" role="alert">
            {{ session($key) }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
@endforeach

@if (session('generated_password'))
    <div class="alert alert-warning">
        <strong>Password sementara untuk {{ session('generated_password.name') }}:</strong>
        <code class="ml-1" style="font-size: 1.1em; user-select: all;">{{ session('generated_password.value') }}</code>
        <br>
        <small>Catat sekarang, password ini hanya ditampilkan sekali. Minta karyawan menggantinya lewat menu Profil Saya setelah login.</small>
    </div>
@endif --}}

@if (session('generated_password'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'warning',
                title: 'Password Sementara',
                html: `
                    <p>Password sementara untuk
                        <strong>{{ e(session('generated_password.name')) }}</strong>:
                    </p>
                    <code style="font-size: 18px; user-select: all;">
                        {{ e(session('generated_password.value')) }}
                    </code>
                    <p class="mt-3">
                        <small>
                            Catat sekarang, password ini hanya ditampilkan sekali.
                            Minta karyawan menggantinya melalui menu Profil Saya setelah login.
                        </small>
                    </p>
                `,
                confirmButtonText: 'Saya Mengerti',
                confirmButtonColor: '#f39c12'
            });
        });
    </script>
@endif

