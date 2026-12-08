@extends('layouts.app')

@section('title', $employee->exists ? 'Edit Karyawan' : 'Tambah Karyawan')

@section('content')
    @php $isSelf = $employee->exists && $employee->is(auth()->user()); @endphp

    <div class="card">
        <div class="card-body">
            @unless ($employee->exists)
                <div class="alert alert-info">
                    Password awal dibuat otomatis dan ditampilkan satu kali setelah data disimpan.
                </div>
            @endunless

            <form method="POST"
                action="{{ $employee->exists ? route('hrd.karyawan.update', $employee) : route('hrd.karyawan.store') }}">
                @csrf
                @if ($employee->exists)
                    @method('PUT')
                @endif

                <div class="row">
                    <div class="col-md-6 form-group">
                        <label for="employee_no">NIK</label>
                        <input type="text" name="employee_no" id="employee_no"
                            value="{{ old('employee_no', $employee->employee_no) }}"
                            class="form-control @error('employee_no') is-invalid @enderror" required>
                        @error('employee_no')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="name">Nama</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $employee->name) }}"
                            class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $employee->email) }}"
                            class="form-control @error('email') is-invalid @enderror" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="phone">Nomor Telepon</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone', $employee->phone) }}"
                            class="form-control @error('phone') is-invalid @enderror" required>
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group">
                        <label for="department_id">Departemen</label>
                        <select name="department_id" id="department_id"
                            class="form-control @error('department_id') is-invalid @enderror">
                            <option value="">-- Tanpa departemen --</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}"
                                    @selected(old('department_id', $employee->department_id) == $department->id)>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('department_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="position">Jabatan</label>
                        <select name="position" id="position"
                            class="form-control @error('position') is-invalid @enderror"
                            data-selected="{{ old('position', $employee->position) }}">
                            <option value="">-- Pilih departemen dulu --</option>
                        </select>
                        @error('position')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <small class="form-text text-muted" id="position-hint"></small>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group">
                        <label for="hire_date">Tanggal Masuk</label>
                        <input type="date" name="hire_date" id="hire_date" max="{{ now()->toDateString() }}"
                            value="{{ old('hire_date', $employee->hire_date?->toDateString()) }}"
                            class="form-control @error('hire_date') is-invalid @enderror">
                        @error('hire_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="role">Role</label>
                        <select name="role" id="role" class="form-control @error('role') is-invalid @enderror"
                            @disabled($isSelf)>
                            <option value="karyawan" @selected(old('role', $employee->role) === 'karyawan')>Karyawan</option>
                            <option value="hrd" @selected(old('role', $employee->role) === 'hrd')>HRD</option>
                        </select>
                        @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        @if ($isSelf)
                            <small class="form-text text-muted">Anda tidak bisa mengubah role akun Anda sendiri.</small>
                        @endif
                    </div>
                </div>

                <input type="hidden" name="is_active" value="0">
                <div class="form-group">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1"
                            @checked(old('is_active', $employee->is_active)) @disabled($isSelf)>
                        <label class="custom-control-label" for="is_active">Akun aktif (bisa login)</label>
                    </div>
                    @if ($isSelf)
                        <small class="form-text text-muted">Anda tidak bisa menonaktifkan akun Anda sendiri.</small>
                    @endif
                </div>

                <div class="col-12 d-flex justify-content-between">
                    <a href="{{ route('hrd.karyawan.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-info">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function () {
            // [id departemen => daftar jabatan], dari config/positions.php
            var catalog = {{ \Illuminate\Support\Js::from($positions) }};

            var $department = $('#department_id');
            var $position = $('#position');
            var $hint = $('#position-hint');
            var selected = $position.data('selected') || '';

            function render() {
                var departmentId = $department.val();
                var options = catalog[departmentId] || [];

                $position.empty();

                if (!departmentId) {
                    $position.append(new Option('-- Pilih departemen dulu --', ''))
                        .prop('disabled', true).prop('required', false);
                    $hint.text('Pilih departemen untuk menampilkan pilihan jabatan.');
                    return;
                }

                if (options.length === 0) {
                    $position.append(new Option('Belum ada pilihan jabatan', ''))
                        .prop('disabled', true).prop('required', false);
                    $hint.text('Departemen ini belum memiliki daftar jabatan, jabatan dikosongkan.');
                    return;
                }

                $position.append(new Option('-- Pilih jabatan --', ''));
                options.forEach(function (name) {
                    $position.append(new Option(name, name, false, name === selected));
                });
                $position.prop('disabled', false).prop('required', true);
                $hint.text('Pilihan jabatan mengikuti departemen.');
            }

            // Ganti departemen: pilihan jabatan lama tidak berlaku lagi
            $department.on('change', function () {
                selected = '';
                render();
            });

            render();
        });
    </script>
@endpush
