{{-- @extends('layouts.app')

@section('title', 'Ajukan Izin')

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('karyawan.izin.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label for="permission_date">Tanggal Izin</label>
                    <input type="date" name="permission_date" id="permission_date"
                        min="{{ now()->toDateString() }}" value="{{ old('permission_date') }}"
                        class="form-control @error('permission_date') is-invalid @enderror" required>
                    @error('permission_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row">
                    <div class="col-md-6 form-group">
                        <label for="start_time">Jam Mulai</label>
                        <input type="time" name="start_time" id="start_time" value="{{ old('start_time') }}"
                            class="form-control @error('start_time') is-invalid @enderror" required>
                        @error('start_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="end_time">Jam Selesai</label>
                        <input type="time" name="end_time" id="end_time" value="{{ old('end_time') }}"
                            class="form-control @error('end_time') is-invalid @enderror" required>
                        @error('end_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <small class="form-text text-muted mb-3">
                    Jam kerja: {{ config('leave.work_start') }}–{{ config('leave.work_end') }}.
                    Izin hanya bisa diajukan pada hari kerja.
                </small>

                <div class="form-group">
                    <label for="reason">Alasan</label>
                    <textarea name="reason" id="reason" rows="3"
                        class="form-control @error('reason') is-invalid @enderror" required>{{ old('reason') }}</textarea>
                    @error('reason')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label for="attachment">Lampiran (opsional)</label>
                    <input type="file" name="attachment" id="attachment" class="form-control-file">
                    <small class="form-text text-muted">PDF, JPG, atau PNG. Maksimal 2 MB.</small>
                    @error('attachment')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <button type="submit" class="btn btn-info">Kirim Pengajuan</button>
                <a href="{{ route('karyawan.izin.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection --}}
@extends('layouts.app')

@section('title', 'Ajukan Izin')

@section('content')
    @include('karyawan.izin._form', ['permissionRequest' => null])
@endsection
