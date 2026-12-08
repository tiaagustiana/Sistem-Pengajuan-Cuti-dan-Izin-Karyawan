@extends('layouts.app')

@section('title', 'Detail Pengajuan Izin')

@section('content')
    <div class="row">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Pengajuan</h5>
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Karyawan</dt>
                        <dd class="col-sm-8">{{ $permissionRequest->user->name }}
                            ({{ $permissionRequest->user->employee_no }})</dd>

                        <dt class="col-sm-4">Departemen</dt>
                        <dd class="col-sm-8">{{ $permissionRequest->user->department?->name ?? '-' }}</dd>

                        <dt class="col-sm-4">Tanggal</dt>
                        <dd class="col-sm-8">{{ $permissionRequest->permission_date->translatedFormat('l, d F Y') }}</dd>

                        <dt class="col-sm-4">Jam</dt>
                        <dd class="col-sm-8">
                            {{ substr($permissionRequest->start_time, 0, 5) }} –
                            {{ substr($permissionRequest->end_time, 0, 5) }}
                        </dd>

                        <dt class="col-sm-4">Alasan</dt>
                        <dd class="col-sm-8">{{ $permissionRequest->reason }}</dd>

                        <dt class="col-sm-4">Lampiran</dt>
                        <dd class="col-sm-8">
                            @if ($permissionRequest->attachment_path)
                                <a href="{{ route('hrd.izin.attachment', $permissionRequest) }}" target="_blank">Lihat
                                    lampiran
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </dd>

                        <dt class="col-sm-4">Diajukan</dt>
                        <dd class="col-sm-8">{{ $permissionRequest->created_at->translatedFormat('d F Y H:i') }}</dd>

                        @if ($permissionRequest->isPending() && $permissionRequest->updated_at->gt($permissionRequest->created_at))
                            <dt class="col-sm-4">Terakhir diubah</dt>
                            <dd class="col-sm-8">
                                {{ $permissionRequest->updated_at->translatedFormat('d F Y H:i') }}
                                <span class="badge badge-warning" style="font-size: 14px;">Diedit karyawan</span>
                            </dd>
                        @endif

                        <dt class="col-sm-4">Status</dt>
                        <dd class="col-sm-8"><x-status-badge :status="$permissionRequest->status" /></dd>

                        @if ($permissionRequest->decided_at)
                            <dt class="col-sm-4">Keputusan</dt>
                            <dd class="col-sm-8">
                                {{ $permissionRequest->decidedBy?->name ?? '-' }},
                                {{ $permissionRequest->decided_at->translatedFormat('d F Y H:i') }}
                            </dd>

                            <dt class="col-sm-4">Catatan</dt>
                            <dd class="col-sm-8">{{ $permissionRequest->decision_note ?: '-' }}</dd>
                        @endif
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            @if ($permissionRequest->isPending())
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Keputusan</h5>
                        <form method="POST" action="{{ route('hrd.izin.approve', $permissionRequest) }}">
                            @csrf
                            <input type="hidden" name="version" value="{{ $permissionRequest->updated_at->timestamp }}">
                            <div class="form-group">
                                <label for="decision_note">
                                    <strong class="text-danger">*</strong>
                                    Catatan
                                    <small class="text-muted">
                                        (wajib jika ditolak)
                                    </small>
                                </label>
                                <textarea name="decision_note" id="decision_note" rows="3"
                                    class="form-control @error('decision_note') is-invalid @enderror">{{ old('decision_note') }}</textarea>
                                @error('decision_note')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12 d-flex justify-content-between">
                                <button type="submit" formaction="{{ route('hrd.izin.reject', $permissionRequest) }}"
                                    class="btn btn-danger">
                                    Tolak
                                </button>
                                <button type="submit" class="btn btn-success">Setujui</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <a href="{{ route('hrd.izin.index') }}" class="btn btn-secondary">Kembali</a>
@endsection
