@extends('layouts.app')

@section('title', 'Sesuaikan Kuota')

@section('content')
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">{{ $balance->user->name }} ({{ $balance->user->employee_no }})</h5>

                    <dl class="row">
                        <dt class="col-sm-5">Jenis Cuti</dt>
                        <dd class="col-sm-7">{{ $balance->leavetype->name }}</dd>
                        <dt class="col-sm-5">Tahun</dt>
                        <dd class="col-sm-7">{{ $balance->year }}</dd>
                        <dt class="col-sm-5">Kuota saat ini</dt>
                        <dd class="col-sm-7">{{ $balance->quota_days }} hari</dd>
                        <dt class="col-sm-5">Terpakai</dt>
                        <dd class="col-sm-7">{{ $balance->used_days }} hari</dd>
                    </dl>

                    <form method="POST" action="{{ route('hrd.saldo.update', $balance) }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="quota_days">Kuota Baru (hari)</label>
                            <input type="number" name="quota_days" id="quota_days" min="{{ $balance->used_days }}" max="365"
                                value="{{ old('quota_days', $balance->quota_days) }}"
                                class="form-control @error('quota_days') is-invalid @enderror" required>
                            @error('quota_days')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <small class="form-text text-muted">Tidak boleh kurang dari hari yang sudah terpakai.</small>
                        </div>

                        <div class="form-group">
                            <label for="note">Catatan Penyesuaian</label>
                            <textarea name="note" id="note" rows="3"
                                class="form-control @error('note') is-invalid @enderror" required>{{ old('note') }}</textarea>
                            @error('note')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <button type="submit" class="btn btn-info">Simpan Penyesuaian</button>
                        <a href="{{ route('hrd.saldo.index', ['year' => $balance->year]) }}" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Riwayat Penyesuaian</h5>
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead><tr><th>Waktu</th><th>Oleh</th><th>Kuota</th><th>Catatan</th></tr></thead>
                            <tbody>
                                @forelse ($balance->adjustments as $adjustment)
                                    <tr>
                                        <td>{{ $adjustment->created_at->translatedFormat('d M Y H:i') }}</td>
                                        <td>{{ $adjustment->adjuster?->name ?? '-' }}</td>
                                        <td>{{ $adjustment->old_quota }} → {{ $adjustment->new_quota }}</td>
                                        <td>{{ $adjustment->note }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted">Belum ada penyesuaian.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
