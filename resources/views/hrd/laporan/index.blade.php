@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="GET">
                <div class="row">
                    <div class="col-md-3 form-group">
                        <label for="type">Jenis Laporan</label>
                        <select name="type" id="type" class="form-control">
                            <option value="cuti" @selected($filters['type'] === 'cuti')>Cuti</option>
                            <option value="izin" @selected($filters['type'] === 'izin')>Izin</option>
                        </select>
                    </div>
                    <div class="col-md-3 form-group">
                        <label for="group">Bentuk</label>
                        <select name="group" id="group" class="form-control">
                            <option value="detail" @selected($filters['group'] === 'detail')>Detail pengajuan</option>
                            <option value="karyawan" @selected($filters['group'] === 'karyawan')>Rekap per karyawan</option>
                            <option value="departemen" @selected($filters['group'] === 'departemen')>Rekap per departemen</option>
                        </select>
                    </div>
                    <div class="col-md-3 form-group">
                        <label for="start">Dari Tanggal</label>
                        <input type="date" name="start" id="start" value="{{ $filters['start'] }}"
                            class="form-control @error('start') is-invalid @enderror">
                        @error('start')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3 form-group">
                        <label for="end">Sampai Tanggal</label>
                        <input type="date" name="end" id="end" value="{{ $filters['end'] }}"
                            class="form-control @error('end') is-invalid @enderror">
                        @error('end')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3 form-group">
                        <label for="department_id">Departemen</label>
                        <select name="department_id" id="department_id" class="form-control">
                            <option value="">Semua</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}" @selected($filters['department_id'] == $department->id)>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 form-group">
                        <label for="leave_type_id">Jenis Cuti <small class="text-muted">(laporan cuti)</small></label>
                        <select name="leave_type_id" id="leave_type_id" class="form-control">
                            <option value="">Semua</option>
                            @foreach ($leaveTypes as $type)
                                <option value="{{ $type->id }}" @selected($filters['leave_type_id'] == $type->id)>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 form-group">
                        <label for="status">Status</label>
                        <select name="status" id="status" class="form-control">
                            @foreach (['approved' => 'Disetujui', 'pending' => 'Menunggu', 'rejected' => 'Ditolak', 'cancelled' => 'Dibatalkan', 'all' => 'Semua status'] as $value => $label)
                                <option value="{{ $value }}" @selected($filters['status'] === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 form-group">
                        <label for="q">Karyawan</label>
                        <input type="text" name="q" id="q" value="{{ $filters['q'] }}" class="form-control"
                            placeholder="Nama / NIK">
                    </div>
                </div>

                <button type="submit" class="btn btn-info">Tampilkan</button>
                <a href="{{ route('hrd.laporan.index') }}" class="btn btn-secondary">Reset</a>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                <div>
                    <h5 class="card-title mb-1">{{ $report['title'] }}</h5>
                    <small class="text-muted">
                        Periode {{ \Carbon\Carbon::parse($filters['start'])->translatedFormat('d F Y') }}
                        – {{ \Carbon\Carbon::parse($filters['end'])->translatedFormat('d F Y') }}.
                        {{ $filters['type'] === 'cuti' ? 'Dihitung berdasarkan tanggal mulai cuti.' : 'Dihitung berdasarkan tanggal izin.' }}
                    </small>
                </div>

                <div>
                    <a href="{{ route('hrd.laporan.export', request()->query()) }}"
                        class="btn btn-danger"><i class="mdi mdi-file-pdf"></i> PDF</a>
                </div>
            </div>

            <div class="mb-3">
                @foreach ($report['summary'] as $label => $value)
                    <span class="badge badge-info p-2 mr-2">{{ $label }}: <strong>{{ $value }}</strong></span>
                @endforeach
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-sm">
                    <thead>
                        <tr>
                            @foreach ($report['headings'] as $heading)
                                <th>{{ $heading }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($report['rows'] as $row)
                            <tr>
                                @foreach ($row as $cell)
                                    <td>{{ $cell }}</td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($report['headings']) }}" class="text-center text-muted">
                                    Tidak ada data pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
