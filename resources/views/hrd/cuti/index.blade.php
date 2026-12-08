@extends('layouts.app')

@section('title', 'Persetujuan Cuti')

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
                            <th>Jenis</th>
                            <th>Tanggal</th>
                            <th>Hari</th>
                            <th>Diajukan</th>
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
                                <td>{{ $item->leavetype->name }}</td>
                                <td>{{ $item->start_date->translatedFormat('d M Y') }} –
                                    {{ $item->end_date->translatedFormat('d M Y') }}</td>
                                <td>{{ $item->total_days }}</td>
                                <td>{{ $item->created_at->diffForHumans() }}</td>
                                <td><x-status-badge :status="$item->status" /></td>
                                <td class="text-right">
                                    <a href="{{ route('hrd.cuti.show', $item) }}" class="btn btn-sm btn-outline-info"
                                        data-toggle="tooltip" data-placement="top" title="Detail">
                                        <i class="mdi mdi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">Tidak ada pengajuan cuti.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $requests->links() }}
        </div>
    </div>
@endsection
