@extends('layouts.app')

@section('title', 'Departemen')

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-end mb-3">
                <a href="{{ route('hrd.departemen.create') }}" class="btn btn-info">
                    <i class="mdi mdi-plus"></i> Tambah Departemen
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Deskripsi</th>
                            <th>Karyawan</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($departments as $department)
                            <tr>
                                <td>{{ $department->name }}</td>
                                <td>{{ $department->description ?: '-' }}</td>
                                <td>{{ $department->users_count }}</td>
                                <td class="text-right">
                                    <a href="{{ route('hrd.departemen.edit', $department) }}"
                                        class="btn btn-sm btn-outline-info"
                                            data-toggle="tooltip" data-placement="top" title="Edit">
                                            <i class="mdi mdi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('hrd.departemen.destroy', $department) }}"
                                        class="d-inline" data-confirm="Hapus departemen ini?">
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
                            <tr><td colspan="4" class="text-center text-muted">Belum ada departemen.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
