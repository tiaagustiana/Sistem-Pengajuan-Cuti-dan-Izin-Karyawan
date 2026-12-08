@extends('layouts.app')

@section('title', 'Dashboard Karyawan')

@section('content')

{{-- Notifikasi Pengajuan Cuti Pending --}}
@php
    $totalPendingDays = $pendingDays->sum();
@endphp

@if ($totalPendingDays > 0)
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <div class="d-flex align-items-center">
            <i class="mdi mdi-information-outline mr-2" style="font-size: 22px;"></i>
            <div>
                <strong>Informasi Pengajuan Cuti</strong>
                <p class="mb-0">
                    Saat ini terdapat pengajuan cuti sebanyak
                    <strong>{{ $totalPendingDays }} hari</strong>
                    yang masih menunggu persetujuan HRD.
                    Silakan pantau status pengajuan Anda secara berkala.
                </p>
            </div>
        </div>

        <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
            <i class="mdi mdi-close"></i>
        </button>
    </div>
@endif

{{-- Card info --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        @php
                            // Daftar kelas warna background untuk variasi card
                            $bgColors = ['bg-cyan', 'bg-success', 'bg-warning', 'bg-danger', 'bg-info', 'bg-primary'];
                        @endphp

                        @forelse ($balances as $index => $balance)
                            @php
                                $type = $balance->leavetype;
                                $unlimited = $type->default_quota_days === 0;
                                // $pending = (int) $pendingDays->get($type->id, 0);

                                // Mengambil warna secara bergantian berdasarkan index loop
                                $bgColor = $bgColors[$index % count($bgColors)];
                            @endphp

                            <div class="col-md-6 col-lg-3">
                                <div class="card card-hover">
                                    <div class="box {{ $bgColor }} text-center p-3">
                                        <!-- Icon (Bisa disesuaikan atau menggunakan icon default MDI) -->
                                        <h1 class="font-light text-white mb-2">
                                            <i class="mdi mdi-calendar-clock"></i>
                                        </h1>

                                        <!-- Judul Cuti -->
                                        <h5 class="text-white mb-1">{{ $type->name }}</h5>

                                        @if ($unlimited)
                                            <h3 class="font-light text-white mb-0">{{ $balance->used_days }} <small
                                                    style="font-size: 12px;">hari terpakai</small></h3>
                                            <small class="text-white-50">Tanpa batas kuota</small>
                                        @else
                                            <h3 class="font-light text-white mb-0">
                                                {{ $balance->remaining_days }} <small style="font-size: 12px;">/
                                                    {{ $balance->quota_days }}
                                                    hari</small>
                                            </h3>
                                            <small class="text-white-50">Terpakai {{ $balance->used_days }} hari</small>
                                        @endif

                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="alert alert-warning">Saldo cuti tahun {{ $year }} belum tersedia.
                                    Hubungi HRD.</div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
{{-- Card info End--}}

    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="card-title mb-0">Pengajuan Cuti Terakhir</h5>
            </div>

            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Jenis</th>
                            <th>Tanggal</th>
                            <th>Hari</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentLeaves as $item)
                            <tr>
                                <td>{{ $item->leavetype->name }}</td>
                                <td>{{ $item->start_date->translatedFormat('d M Y') }} –
                                    {{ $item->end_date->translatedFormat('d M Y') }}</td>
                                <td>{{ $item->total_days }}</td>
                                <td><x-status-badge :status="$item->status" /></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">Belum ada pengajuan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="card-title mb-0">Pengajuan Izin Terakhir</h5>
            </div>

            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentPermissions as $item)
                            <tr>
                                <td>{{ $item->permission_date->translatedFormat('d M Y') }}</td>
                                <td>{{ substr($item->start_time, 0, 5) }} – {{ substr($item->end_time, 0, 5) }}</td>
                                <td><x-status-badge :status="$item->status" /></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">Belum ada pengajuan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
