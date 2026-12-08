@extends('layouts.app')

@section('title', 'Riwayat Cuti')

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
                <a href="{{ route('karyawan.cuti.create') }}" class="btn btn-info">
                    <i class="mdi mdi-plus"></i> Ajukan Cuti
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Jenis</th>
                            <th>Tanggal</th>
                            <th>Hari</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($requests as $item)
                            <tr>
                                <td>{{ $item->leavetype->name }}</td>
                                <td>{{ $item->start_date->translatedFormat('d M Y') }} –
                                    {{ $item->end_date->translatedFormat('d M Y') }}</td>
                                <td>{{ $item->total_days }}</td>
                                <td><x-status-badge :status="$item->status" /></td>
                                {{-- <td class="text-right">
                                    <a href="{{ route('karyawan.cuti.show', $item) }}" class="btn btn-sm btn-outline-info">
                                        <i class="mdi mdi-eye"></i>
                                        Detail
                                    </a>
                                    @can('cancel', $item)
                                        <form method="POST" action="{{ route('karyawan.cuti.cancel', $item) }}"
                                            class="d-inline" data-confirm="Batalkan pengajuan ini?">
                                            @csrf
                                            @method('PATCH')
                                            @can('update', $item)
                                                <a href="{{ route('karyawan.cuti.edit', $item) }}"
                                                    class="btn btn-sm btn-outline-warning">Edit</a>
                                            @endcan
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Batalkan</button>
                                        </form>
                                    @endcan
                                </td> --}}
                                <td class="text-right">
                                    <a href="{{ route('karyawan.cuti.show', $item) }}" class="btn btn-sm btn-outline-info" data-toggle="tooltip" data-placement="top" title="Detail">
                                        <i class="mdi mdi-eye"></i>
                                    </a>
                                    @can('cancel', $item)
                                        <form method="POST" action="{{ route('karyawan.cuti.cancel', $item) }}"
                                            class="d-inline" data-confirm="Batalkan pengajuan ini?">
                                            @csrf
                                            @method('PATCH')
                                            @can('update', $item)
                                                <a href="{{ route('karyawan.cuti.edit', $item) }}"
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
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada pengajuan cuti.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $requests->links() }}
        </div>
    </div>
@endsection
