@extends('layouts.app')

@section('title', 'Riwayat Izin')

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <form method="GET">
                    <select name="status" class="form-control" onchange="this.form.submit()">
                        <option value="">Semua status</option>
                        @foreach (['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'cancelled' => 'Dibatalkan'] as $value => $label)
                            <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </form>
                <a href="{{ route('karyawan.izin.create') }}" class="btn btn-info">
                    <i class="mdi mdi-plus"></i> Ajukan Izin
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Alasan</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($requests as $item)
                            <tr>
                                <td>{{ $item->permission_date->translatedFormat('d M Y') }}</td>
                                <td>{{ substr($item->start_time, 0, 5) }} – {{ substr($item->end_time, 0, 5) }}</td>
                                <td>{{ Str::limit($item->reason, 40) }}</td>
                                <td><x-status-badge :status="$item->status" /></td>
                                <td class="text-right">
                                    <a href="{{ route('karyawan.izin.show', $item) }}" class="btn btn-sm btn-outline-info" data-toggle="tooltip" data-placement="top" title="Detail">
                                        <i class="mdi mdi-eye"></i>
                                    </a>
                                    @can('cancel', $item)
                                        <form method="POST" action="{{ route('karyawan.izin.cancel', $item) }}"
                                            class="d-inline" data-confirm="Batalkan pengajuan ini?">
                                            @csrf
                                            @method('PATCH')
                                            @can('update', $item)
                                                <a href="{{ route('karyawan.izin.edit', $item) }}"
                                                    class="btn btn-sm btn-outline-warning" data-toggle="tooltip" data-placement="top" title="Edit">
                                                    <i class="mdi mdi-pencil"></i>
                                                </a>
                                            @endcan
                                            <button type="submit" class="btn btn-sm btn-outline-danger" data-toggle="tooltip" data-placement="top" title="Batalkan">
                                                <i class="mdi mdi-delete"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted">Belum ada pengajuan izin.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $requests->links() }}
        </div>
    </div>
@endsection
