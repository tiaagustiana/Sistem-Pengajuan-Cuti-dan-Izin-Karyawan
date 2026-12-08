@extends('layouts.app')

@section('title', 'Persetujuan Izin')

@section('content')
    <div class="card">
        <div class="card-body">
            @include('hrd.partials.filter')

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Karyawan</th>
                            <th>Departemen</th>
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
                                <td>{{ $item->user->name }}<br><small
                                        class="text-muted">{{ $item->user->employee_no }}</small></td>
                                <td>{{ $item->user->department?->name ?? '-' }}</td>
                                <td>{{ $item->permission_date->translatedFormat('d M Y') }}</td>
                                <td>{{ substr($item->start_time, 0, 5) }} – {{ substr($item->end_time, 0, 5) }}</td>
                                <td>{{ Str::limit($item->reason, 40) }}</td>
                                <td><x-status-badge :status="$item->status" /></td>
                                <td class="text-right">
                                    <a href="{{ route('hrd.izin.show', $item) }}" class="btn btn-sm btn-outline-info"
                                        data-toggle="tooltip" data-placement="top" title="Detail">
                                        <i class="mdi mdi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">Tidak ada pengajuan izin.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $requests->links() }}
        </div>
    </div>
@endsection
