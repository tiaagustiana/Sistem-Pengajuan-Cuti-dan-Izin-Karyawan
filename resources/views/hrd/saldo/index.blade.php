@extends('layouts.app')

@section('title', 'Kelola Saldo Cuti')

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start flex-wrap">
                <form method="GET" class="form-inline mb-3">
                    <select name="year" class="form-control mr-2 mb-2">
                        @foreach ($years as $y)
                            <option value="{{ $y }}" @selected($year === $y)>{{ $y }}</option>
                        @endforeach
                    </select>

                    <input type="text" name="q" value="{{ request('q') }}" class="form-control mr-2 mb-2"
                        placeholder="Cari nama / NIK">

                    <select name="department_id" class="form-control mr-2 mb-2">
                        <option value="">Semua departemen</option>
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}" @selected(request('department_id') == $department->id)>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>

                    <select name="leave_type_id" class="form-control mr-2 mb-2">
                        <option value="">Semua jenis cuti</option>
                        @foreach ($leaveTypes as $type)
                            <option value="{{ $type->id }}" @selected(request('leave_type_id') == $type->id)>
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="btn btn-info mb-2 mr-2">Tampilkan</button>
                    <a href="{{ route('hrd.saldo.index') }}" class="btn btn-secondary mb-2">Reset</a>
                </form>

                <form method="POST" action="{{ route('hrd.saldo.generate') }}" class="form-inline mb-3"
                    data-confirm="Buat saldo yang belum ada untuk semua karyawan aktif? Saldo yang sudah ada tidak diubah.">
                    @csrf
                    <select name="year" class="form-control mr-2">
                        <option value="{{ now()->year }}">{{ now()->year }}</option>
                        <option value="{{ now()->year + 1 }}">{{ now()->year + 1 }}</option>
                    </select>
                    <button type="submit" class="btn btn-success">
                        <i class="mdi mdi-plus"></i> Generate Saldo
                    </button>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>NIK</th><th>Nama</th><th>Departemen</th><th>Jenis Cuti</th>
                            <th>Kuota</th><th>Terpakai</th><th>Sisa</th><th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($balances as $item)
                            @php $unlimited = $item->leavetype->default_quota_days === 0; @endphp
                            <tr>
                                <td>{{ $item->user->employee_no }}</td>
                                <td>
                                    {{ $item->user->name }}
                                    @unless ($item->user->is_active)
                                        <span class="badge badge-secondary">Nonaktif</span>
                                    @endunless
                                </td>
                                <td>{{ $item->user->department?->name ?? '-' }}</td>
                                <td>{{ $item->leavetype->name }}</td>
                                <td>{{ $unlimited ? 'Tanpa batas' : $item->quota_days }}</td>
                                <td>{{ $item->used_days }}</td>
                                <td>{{ $unlimited ? '-' : $item->remaining_days }}</td>
                                <td class="text-right">
                                    @unless ($unlimited)
                                        <a href="{{ route('hrd.saldo.edit', $item) }}" class="btn btn-sm btn-outline-info">Sesuaikan</a>
                                    @endunless
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">
                                    Belum ada saldo untuk tahun {{ $year }}. Gunakan tombol Generate Saldo.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $balances->links() }}
        </div>
    </div>
@endsection
