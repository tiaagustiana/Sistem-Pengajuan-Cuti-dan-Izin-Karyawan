@extends('layouts.app')

@section('title', 'Detail Pengajuan Cuti')

@section('content')
    <div class="row">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Pengajuan</h5>
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Karyawan</dt>
                        <dd class="col-sm-8">{{ $leaveRequest->user->name }} ({{ $leaveRequest->user->employee_no }})</dd>

                        <dt class="col-sm-4">Departemen</dt>
                        <dd class="col-sm-8">{{ $leaveRequest->user->department?->name ?? '-' }}</dd>

                        <dt class="col-sm-4">Jenis Cuti</dt>
                        <dd class="col-sm-8">{{ $leaveRequest->leavetype->name }}</dd>

                        <dt class="col-sm-4">Tanggal</dt>
                        <dd class="col-sm-8">
                            {{ $leaveRequest->start_date->translatedFormat('d F Y') }} –
                            {{ $leaveRequest->end_date->translatedFormat('d F Y') }}
                        </dd>

                        <dt class="col-sm-4">Total Hari Kerja</dt>
                        <dd class="col-sm-8">{{ $leaveRequest->total_days }} hari</dd>

                        <dt class="col-sm-4">Alasan</dt>
                        <dd class="col-sm-8">{{ $leaveRequest->reason }}</dd>

                        <dt class="col-sm-4">Lampiran</dt>
                        <dd class="col-sm-8">
                            @if ($leaveRequest->attachment_path)
                                <a href="{{ route('hrd.cuti.attachment', $leaveRequest) }}" target="_blank">Lihat lampiran</a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </dd>

                        <dt class="col-sm-4">Diajukan</dt>
                        <dd class="col-sm-8">{{ $leaveRequest->created_at->translatedFormat('d F Y H:i') }}</dd>

                        @if ($leaveRequest->isPending() && $leaveRequest->updated_at->gt($leaveRequest->created_at))
                            <dt class="col-sm-4">Terakhir diubah</dt>
                            <dd class="col-sm-8">
                                {{ $leaveRequest->updated_at->translatedFormat('d F Y H:i') }}
                                <span class="badge badge-warning" style="font-size: 14px;">Diedit karyawan</span>
                            </dd>
                        @endif

                        <dt class="col-sm-4">Status</dt>
                        <dd class="col-sm-8"><x-status-badge :status="$leaveRequest->status" /></dd>

                        @if ($leaveRequest->decided_at)
                            <dt class="col-sm-4">Keputusan</dt>
                            <dd class="col-sm-8">
                                {{ $leaveRequest->decidedBy?->name ?? '-' }},
                                {{ $leaveRequest->decided_at->translatedFormat('d F Y H:i') }}
                            </dd>

                            <dt class="col-sm-4">Catatan</dt>
                            <dd class="col-sm-8">{{ $leaveRequest->decision_note ?: '-' }}</dd>
                        @endif
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            @php $unlimited = $leaveRequest->leavetype->default_quota_days === 0; @endphp

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Saldo {{ $leaveRequest->leavetype->name }} {{ $leaveRequest->start_date->year }}</h5>

                    @if ($unlimited)
                        <p class="mb-0">Tanpa batas kuota. Terpakai: {{ $balance?->used_days ?? 0 }} hari.</p>
                    @elseif ($balance)
                        @php $after = $balance->remaining_days - $leaveRequest->total_days; @endphp
                        <table class="table table-sm mb-0">
                            <tr><td>Kuota</td><td class="text-right">{{ $balance->quota_days }} hari</td></tr>
                            <tr><td>Terpakai</td><td class="text-right">{{ $balance->used_days }} hari</td></tr>
                            <tr><td>Sisa saat ini</td><td class="text-right">{{ $balance->remaining_days }} hari</td></tr>
                            @if ($leaveRequest->isPending())
                                <tr>
                                    <td>Sisa jika disetujui</td>
                                    <td class="text-right">
                                        <strong class="{{ $after < 0 ? 'text-danger' : 'text-success' }}">{{ $after }} hari</strong>
                                    </td>
                                </tr>
                            @endif
                        </table>
                        @if ($leaveRequest->isPending() && $after < 0)
                            <div class="alert alert-danger mt-3 mb-0">Kuota tidak mencukupi, pengajuan ini tidak bisa disetujui.</div>
                        @endif
                    @else
                        <div class="alert alert-warning mb-0">Saldo tahun ini belum tersedia untuk karyawan ini.</div>
                    @endif
                </div>
            </div>

            @if ($leaveRequest->isPending())
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Keputusan</h5>
                        <form method="POST" action="{{ route('hrd.cuti.approve', $leaveRequest) }}">
                            @csrf
                            <input type="hidden" name="version" value="{{ $leaveRequest->updated_at->timestamp }}">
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
                                @error('decision_note')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12 d-flex justify-content-between">
                                <button type="submit" formaction="{{ route('hrd.cuti.reject', $leaveRequest) }}"
                                    class="btn btn-danger">
                                    Tolak
                                </button>
                                <button type="submit" class="btn btn-success">Setujui</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

            @if ($leaveRequest->isApproved() && $leaveRequest->end_date->gte(today()))
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Batalkan Persetujuan</h5>
                        <form method="POST" action="{{ route('hrd.cuti.revoke', $leaveRequest) }}"
                            data-confirm="Batalkan cuti yang sudah disetujui? Saldo karyawan akan dikembalikan.">
                            @csrf
                            <div class="form-group">
                                <label for="revoke_note">Alasan pembatalan</label>
                                <textarea name="decision_note" id="revoke_note" rows="2"
                                    class="form-control @error('decision_note') is-invalid @enderror" required>{{ old('decision_note') }}</textarea>
                                @error('decision_note')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <button type="submit" class="btn btn-outline-danger">Batalkan Persetujuan</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <a href="{{ route('hrd.cuti.index') }}" class="btn btn-secondary">Kembali</a>
@endsection
