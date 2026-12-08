@php
    $swalData = [
        'success'  => session('success'),
        'warning'  => session('warning'),
        'info'     => session('info'),
        'error'    => session('error'),
        'errors'   => $errors->all(),
        'password' => session('generated_password'),
    ];
@endphp

<script>
(function () {
    var data = {{ \Illuminate\Support\Js::from($swalData) }};
    var primary = '#009efb';
    var secondary = '#6c757d';

    // Konfirmasi sebelum submit: <form data-confirm="Pesan konfirmasi">
    document.addEventListener('submit', function (event) {
        var form = event.target;
        var message = form.dataset ? form.dataset.confirm : null;

        if (!message || form.dataset.confirmed === '1') { return; }

        if (typeof Swal === 'undefined') {
            if (!window.confirm(message)) { event.preventDefault(); }
            return;
        }

        event.preventDefault();
        var submitter = event.submitter;

        Swal.fire({
            icon: 'warning',
            title: 'Konfirmasi',
            text: message,
            showCancelButton: true,
            confirmButtonText: 'Ya, lanjutkan',
            cancelButtonText: 'Batal',
            confirmButtonColor: primary,
            cancelButtonColor: secondary,
            reverseButtons: true,
            focusCancel: true
        }).then(function (result) {
            if (result.isConfirmed) {
                form.dataset.confirmed = '1';
                form.requestSubmit(submitter || undefined);
            }
        });
    });

    function node(tag, content, style) {
        var element = document.createElement(tag);
        element.textContent = content;
        if (style) { element.style.cssText = style; }
        return element;
    }

    // Cadangan bila SweetAlert gagal dimuat: pesan tetap sampai ke pengguna
    if (typeof Swal === 'undefined') {
        var plain = data.password
            ? (data.success ? data.success + '\n' : '') + 'Password sementara untuk ' + data.password.name + ': ' + data.password.value
            : (data.error || data.errors.join('\n') || data.success || data.warning || data.info);
        if (plain) { window.alert(plain); }
        return;
    }

    var Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3500,
        timerProgressBar: true
    });

    // Satu popup per halaman, urut berdasarkan kepentingan
    if (data.password) {
        var box = document.createElement('div');
        if (data.success) { box.appendChild(node('p', data.success)); }
        box.appendChild(node('p', 'Password sementara untuk ' + data.password.name + ':', 'margin-bottom:6px'));
        box.appendChild(node('code', data.password.value, 'font-size:1.4em;user-select:all'));
        box.appendChild(node('p', 'Catat sekarang, password ini hanya ditampilkan sekali. Minta karyawan menggantinya lewat menu Profil Saya setelah login.', 'margin-top:12px;font-size:.9em;color:' + secondary));

        Swal.fire({
            icon: 'warning',
            title: 'Password sementara',
            html: box,
            confirmButtonText: 'Sudah saya catat',
            confirmButtonColor: primary,
            allowOutsideClick: false,
            allowEscapeKey: false
        });
    } else if (data.error) {
        Swal.fire({ icon: 'error', title: 'Gagal', text: data.error, confirmButtonText: 'Mengerti', confirmButtonColor: primary });
    } else if (data.errors.length) {
        var list = document.createElement('ul');
        list.style.cssText = 'text-align:left;margin:0;padding-left:1.2em';
        data.errors.forEach(function (message) { list.appendChild(node('li', message)); });

        Swal.fire({ icon: 'error', title: 'Periksa kembali isian Anda', html: list, confirmButtonText: 'Mengerti', confirmButtonColor: primary });
    } else if (data.success) {
        Toast.fire({ icon: 'success', title: data.success });
    } else if (data.warning) {
        Toast.fire({ icon: 'warning', title: data.warning });
    } else if (data.info) {
        Toast.fire({ icon: 'info', title: data.info });
    }
})();
</script>
