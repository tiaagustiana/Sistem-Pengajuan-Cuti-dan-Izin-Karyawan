@extends('layouts.app')

@section('title', 'Jenis Cuti')

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-end mb-3">
                <a href="{{ route('hrd.jenis-cuti.create') }}" class="btn btn-info">
                    <i class="mdi mdi-plus"></i> Tambah Jenis Cuti
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nama</th><th>Kuota Default</th><th>Lampiran</th>
                            <th>Dipakai</th><th>Status</th><th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($leaveTypes as $type)
                            <tr>
                                <td>{{ $type->name }}</td>
                                <td>{{ $type->default_quota_days === 0 ? 'Tanpa batas' : $type->default_quota_days . ' hari' }}</td>
                                <td>{{ $type->requires_attachment ? 'Wajib' : 'Opsional' }}</td>
                                <td>{{ $type->leave_requests_count }} pengajuan</td>
                                <td>
                                    <span class="badge badge-{{ $type->is_active ? 'success' : 'secondary' }}" style="font-size: 14px;">
                                        {{ $type->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('hrd.jenis-cuti.edit', $type) }}"
                                        class="btn btn-sm btn-outline-info"
                                            data-toggle="tooltip" data-placement="top" title="Edit">
                                            <i class="mdi mdi-pencil"></i>
                                        </a>
                                    <form method="POST" action="{{ route('hrd.jenis-cuti.destroy', $type) }}"
                                        class="d-inline" data-confirm="Hapus jenis cuti ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                            data-toggle="tooltip" data-placement="top" title="Hapus">
                                            <i class="mdi mdi-delete"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted">Belum ada jenis cuti.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
