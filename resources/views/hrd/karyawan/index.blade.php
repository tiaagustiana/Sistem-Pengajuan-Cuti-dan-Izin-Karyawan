@extends('layouts.app')

@section('title', 'Karyawan')

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start flex-wrap">
                <form method="GET" class="form-inline mb-3">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control mr-2 mb-2"
                        placeholder="Cari nama / NIK / email">

                    <select name="department_id" class="form-control mr-2 mb-2">
                        <option value="">Semua departemen</option>
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}" @selected(request('department_id') == $department->id)>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>

                    <select name="role" class="form-control mr-2 mb-2">
                        <option value="">Semua role</option>
                        <option value="karyawan" @selected(request('role') === 'karyawan')>Karyawan</option>
                        <option value="hrd" @selected(request('role') === 'hrd')>HRD</option>
                    </select>

                    <select name="status" class="form-control mr-2 mb-2">
                        <option value="">Semua status</option>
                        <option value="active" @selected(request('status') === 'active')>Aktif</option>
                        <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
                    </select>

                    <button type="submit" class="btn btn-info mb-2 mr-2">Filter</button>
                    <a href="{{ route('hrd.karyawan.index') }}" class="btn btn-secondary mb-2">Reset</a>
                </form>

                <a href="{{ route('hrd.karyawan.create') }}" class="btn btn-info mb-3">
                    <i class="mdi mdi-plus"></i> Tambah Karyawan
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>NIK</th>
                            <th>Nama</th>
                            <th>Departemen</th>
                            <th>Jabatan</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($employees as $item)
                            <tr>
                                <td>{{ $item->employee_no }}</td>
                                <td>{{ $item->name }}
                                    <br>
                                    <small class="text-muted">{{ $item->email }}</small>
                                </td>
                                <td>{{ $item->department?->name ?? '-' }}</td>
                                <td>{{ $item->position ?: '-' }}</td>
                                <td>
                                    <span class="badge badge-{{ $item->isHrd() ? 'info' : 'warning' }}"
                                        style="font-size: 14px;">
                                        {{ $item->isHrd() ? 'HRD' : 'Karyawan' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-{{ $item->is_active ? 'success' : 'secondary' }}"
                                        style="font-size: 14px;">
                                        {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="text-right text-nowrap">
                                    <a href="{{ route('hrd.karyawan.edit', $item) }}" class="btn btn-sm btn-outline-warning"
                                        data-toggle="tooltip" data-placement="top" title="Edit">
                                        <i class="mdi mdi-pencil"></i>
                                    </a>

                                    <form method="POST" action="{{ route('hrd.karyawan.reset-password', $item) }}"
                                        class="d-inline"
                                        data-confirm="Reset password {{ $item->name }}? Password lama tidak berlaku lagi.">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-info"
                                            data-toggle="tooltip" data-placement="top" title="Reset Password">
                                            <i class="mdi mdi-restart"></i>
                                        </button>
                                    </form>

                                    @if (!$item->is(auth()->user()))
                                        <form method="POST" action="{{ route('hrd.karyawan.status', $item) }}"
                                            class="d-inline"
                                            data-confirm="{{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }} akun {{ $item->name }}?">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="btn btn-sm btn-outline-{{ $item->is_active ? 'danger' : 'success' }}"
                                                data-toggle="tooltip" data-placement="top"
                                                title="{{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                                <i
                                                    class="mdi {{ $item->is_active ? 'mdi-close-circle-outline' : 'mdi-check-circle-outline' }}"></i>
                                            </button>
                                        </form>

                                        @php $hasHistory = ($item->leave_requests_count + $item->permission_requests_count) > 0; @endphp

                                        @if ($hasHistory)
                                            {{-- Punya riwayat pengajuan: tidak boleh dihapus, hanya dinonaktifkan --}}
                                            <span class="d-inline-block" tabindex="0"
                                                title="Punya riwayat pengajuan, tidak bisa dihapus. Nonaktifkan saja.">
                                                <button type="button" class="btn btn-sm btn-outline-secondary" disabled
                                                    style="pointer-events: none;">
                                                    <i class="mdi mdi-delete"></i>
                                                </button>
                                            </span>
                                        @else
                                            <form method="POST" action="{{ route('hrd.karyawan.destroy', $item) }}"
                                                class="d-inline"
                                                data-confirm="Hapus akun {{ $item->name }} secara permanen? Tindakan ini tidak dapat dibatalkan.">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger"
                                                    data-toggle="tooltip" data-placement="top" title="Hapus">
                                                    <i class="mdi mdi-delete-empty"></i>
                                                </button>
                                            </form>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">Tidak ada karyawan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $employees->links() }}
        </div>
    </div>
@endsection
