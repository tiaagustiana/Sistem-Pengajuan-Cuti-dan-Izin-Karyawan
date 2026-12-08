@extends('layouts.app')

@section('title', 'Detail Pengajuan Izin')

@section('content')
    <div class="card">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Tanggal</dt>
                <dd class="col-sm-9">{{ $permissionRequest->permission_date->translatedFormat('l, d F Y') }}</dd>

                <dt class="col-sm-3">Jam</dt>
                <dd class="col-sm-9">
                    {{ substr($permissionRequest->start_time, 0, 5) }} – {{ substr($permissionRequest->end_time, 0, 5) }}
                </dd>

                <dt class="col-sm-3">Alasan</dt>
                <dd class="col-sm-9">{{ $permissionRequest->reason }}</dd>

                <dt class="col-sm-3">Lampiran</dt>
                <dd class="col-sm-9">
                    @if ($permissionRequest->attachment_path)
                        <a href="{{ route('karyawan.izin.attachment', $permissionRequest) }}" target="_blank">Lihat lampiran</a>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </dd>

                <dt class="col-sm-3">Status</dt>
                <dd class="col-sm-9"><x-status-badge :status="$permissionRequest->status" /></dd>

                @if ($permissionRequest->decided_at)
                    <dt class="col-sm-3">Diputuskan oleh</dt>
                    <dd class="col-sm-9">
                        {{ $permissionRequest->decidedBy?->name ?? '-' }}
                        pada {{ $permissionRequest->decided_at->translatedFormat('d F Y H:i') }}
                    </dd>

                    <dt class="col-sm-3">Catatan HRD</dt>
                    <dd class="col-sm-9">{{ $permissionRequest->decision_note ?: '-' }}</dd>
                @endif
            </dl>
        </div>
    </div>

    <a href="{{ route('karyawan.izin.index') }}" class="btn btn-secondary">Kembali</a>

    @can('cancel', $permissionRequest)
        <form method="POST" action="{{ route('karyawan.izin.cancel', $permissionRequest) }}"
            class="d-inline" data-confirm="Batalkan pengajuan ini?">
            @csrf
            @method('PATCH')
            @can('update', $permissionRequest)
                <a href="{{ route('karyawan.izin.edit', $permissionRequest) }}" class="btn btn-warning">Edit Pengajuan</a>
            @endcan
            <button type="submit" class="btn btn-danger">Batalkan Pengajuan</button>
        </form>
    @endcan
@endsection
