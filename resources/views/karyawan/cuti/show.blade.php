@extends('layouts.app')

@section('title', 'Detail Pengajuan Cuti')

@section('content')
    <div class="card">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Jenis Cuti</dt>
                <dd class="col-sm-9">{{ $leaveRequest->leavetype->name }}</dd>

                <dt class="col-sm-3">Tanggal</dt>
                <dd class="col-sm-9">
                    {{ $leaveRequest->start_date->translatedFormat('d F Y') }} –
                    {{ $leaveRequest->end_date->translatedFormat('d F Y') }}
                </dd>

                <dt class="col-sm-3">Total Hari Kerja</dt>
                <dd class="col-sm-9">{{ $leaveRequest->total_days }} hari</dd>

                <dt class="col-sm-3">Diajukan</dt>
                <dd class="col-sm-9">{{ $leaveRequest->created_at->translatedFormat('d F Y H:i') }}</dd>

                <dt class="col-sm-3">Alasan</dt>
                <dd class="col-sm-9">{{ $leaveRequest->reason }}</dd>

                <dt class="col-sm-3">Lampiran</dt>
                <dd class="col-sm-9">
                    @if ($leaveRequest->attachment_path)
                        <a href="{{ route('karyawan.cuti.attachment', $leaveRequest) }}" target="_blank">Lihat lampiran</a>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </dd>

                <dt class="col-sm-3">Status</dt>
                <dd class="col-sm-9"><x-status-badge :status="$leaveRequest->status" /></dd>

                @if ($leaveRequest->decided_at)
                    <dt class="col-sm-3">Diputuskan oleh</dt>
                    <dd class="col-sm-9">
                        {{ $leaveRequest->decidedBy?->name ?? '-' }}
                        pada {{ $leaveRequest->decided_at->translatedFormat('d F Y H:i') }}
                    </dd>

                    <dt class="col-sm-3">Catatan HRD</dt>
                    <dd class="col-sm-9">{{ $leaveRequest->decision_note ?: '-' }}</dd>
                @endif
            </dl>
        </div>
    </div>

    <a href="{{ route('karyawan.cuti.index') }}" class="btn btn-secondary">Kembali</a>

    @can('cancel', $leaveRequest)
        <form method="POST" action="{{ route('karyawan.cuti.cancel', $leaveRequest) }}" class="d-inline"
            data-confirm="Batalkan pengajuan ini?">
            @csrf
            @method('PATCH')
            @can('update', $leaveRequest)
                <a href="{{ route('karyawan.cuti.edit', $leaveRequest) }}" class="btn btn-warning">Edit Pengajuan</a>
            @endcan
            <button type="submit" class="btn btn-danger">Batalkan Pengajuan</button>
        </form>
    @endcan
@endsection
