@extends('layouts.app')

@section('title', $leaveType->exists ? 'Edit Jenis Cuti' : 'Tambah Jenis Cuti')

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="POST"
                action="{{ $leaveType->exists ? route('hrd.jenis-cuti.update', $leaveType) : route('hrd.jenis-cuti.store') }}">
                @csrf
                @if ($leaveType->exists)
                    @method('PUT')
                @endif

                <div class="form-group">
                    <label for="name">Nama</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $leaveType->name) }}"
                        class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label for="default_quota_days">Kuota Default (hari per tahun)</label>
                    <input type="number" name="default_quota_days" id="default_quota_days" min="0" max="365"
                        value="{{ old('default_quota_days', $leaveType->default_quota_days) }}"
                        class="form-control @error('default_quota_days') is-invalid @enderror" required>
                    @error('default_quota_days')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <small class="form-text text-muted">
                        Isi <strong>0</strong> untuk jenis cuti tanpa batas kuota (misalnya cuti sakit).
                        @if ($leaveType->exists)
                            Perubahan kuota hanya berlaku untuk saldo yang dibuat sesudahnya;
                            saldo yang sudah ada tidak berubah.
                        @endif
                    </small>
                </div>

                <input type="hidden" name="requires_attachment" value="0">
                <div class="form-group">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="requires_attachment"
                            name="requires_attachment" value="1"
                            @checked(old('requires_attachment', $leaveType->requires_attachment))>
                        <label class="custom-control-label" for="requires_attachment">Wajib melampirkan dokumen</label>
                    </div>
                </div>

                <input type="hidden" name="is_active" value="0">
                <div class="form-group">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="is_active"
                            name="is_active" value="1"
                            @checked(old('is_active', $leaveType->is_active))>
                        <label class="custom-control-label" for="is_active">Aktif (bisa dipilih karyawan)</label>
                    </div>
                </div>

                <div class="col-12 d-flex justify-content-between">
                    <a href="{{ route('hrd.jenis-cuti.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-info">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
