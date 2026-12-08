@extends('layouts.app')

@section('title', 'Dashboard HRD')

@section('content')
    {{-- Card Info --}}
    <div class="row">
        <div class="col-md-6 col-lg-3">
            <a href="{{ route('hrd.cuti.index') }}" style="text-decoration:none">
                <div class="card card-hover">
                    <div class="box bg-cyan text-center">
                        <h1 class="font-light text-white"><i class="mdi mdi-calendar-clock"></i></h1>
                        <h3 class="font-light text-white mb-1">{{ $stats['pending_leaves'] }}</h3>
                        <h6 class="text-white">Cuti Menunggu</h6>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-3">
            <a href="{{ route('hrd.izin.index') }}" style="text-decoration:none">
                <div class="card card-hover">
                    <div class="box bg-primary text-center">
                        <h1 class="font-light text-white"><i class="mdi mdi-clock"></i></h1>
                        <h3 class="font-light text-white mb-1">{{ $stats['pending_permissions'] }}</h3>
                        <h6 class="text-white">Izin Menunggu</h6>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card card-hover">
                <div class="box bg-orange text-center">
                    <h1 class="font-light text-white"><i class="mdi mdi-beach"></i></h1>
                    <h3 class="font-light text-white mb-1">{{ $stats['absent_today'] }}</h3>
                    <h6 class="text-white">Cuti / Izin Hari Ini</h6>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <a href="{{ route('hrd.karyawan.index', ['status' => 'active', 'role' => 'karyawan']) }}" style="text-decoration:none">
                <div class="card card-hover">
                    <div class="box bg-success text-center">
                        <h1 class="font-light text-white"><i class="mdi mdi-account-multiple"></i></h1>
                        <h3 class="font-light text-white mb-1">{{ $stats['active_employees'] }}</h3>
                        <h6 class="text-white">Karyawan Aktif</h6>
                    </div>
                </div>
            </a>
        </div>
    </div>
    {{-- Card Info --}}

    {{-- Menunggu persetujuan: cuti dan izin dalam satu tabel --}}
    @php $totalPending = $stats['pending_leaves'] + $stats['pending_permissions']; @endphp
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center flex-wrap mb-3">
                        <h5 class="card-title mb-0">Menunggu Persetujuan</h5>
                        <span class="badge badge-pill badge-danger ml-2">{{ $totalPending }}</span>
                        <div class="ml-auto">
                            <a href="{{ route('hrd.cuti.index') }}" class="btn btn-sm btn-outline-secondary">Semua cuti</a>
                            <a href="{{ route('hrd.izin.index') }}" class="btn btn-sm btn-outline-secondary">Semua izin</a>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="approval-table">
                            <thead>
                                <tr>
                                    <th>Karyawan</th>
                                    <th>Deskripsi</th>
                                    <th>Waktu</th>
                                    <th>Diajukan</th>
                                    <th>Jenis</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($approvals as $row)
                                    <tr data-href="{{ $row['url'] }}" style="cursor:pointer">
                                        <td>
                                            <a href="{{ $row['url'] }}" class="font-weight-bold text-dark">{{ $row['name'] }}</a><br>
                                            <small class="text-muted">{{ $row['department'] }}</small>
                                        </td>
                                        <td>
                                            <p class="text-muted ml-1">{{ $row['detail'] }}</p>
                                        </td>
                                        <td>{{ $row['when'] }}</td>
                                        <td>{{ $row['submitted']->diffForHumans() }}</td>
                                        <td>
                                            @if ($row['type'] === 'cuti')
                                                <span class="badge bg-cyan text-white" style="font-size: 14px">Cuti</span>
                                            @else
                                                <span class="badge badge-primary" style="font-size: 14px">Izin</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted">Tidak ada pengajuan yang menunggu.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($totalPending > $approvals->count())
                        <small class="text-muted d-block mt-3">
                            Menampilkan {{ $approvals->count() }} dari {{ $totalPending }} pengajuan yang menunggu (terlama di atas).
                        </small>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Cuti dan izin hari ini --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-0">Cuti dan Izin Hari Ini</h5>
                    <p class="text-muted mb-3">{{ now()->translatedFormat('l, d F Y') }}</p>

                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr><th>Karyawan</th><th>Keterangan</th><th>Status</th></tr>
                            </thead>
                            <tbody>
                                @forelse ($todayRows as $row)
                                    <tr>
                                        <td>
                                            <strong>{{ $row['name'] }}</strong><br>
                                            <small class="text-muted">{{ $row['department'] }}</small>
                                        </td>
                                        <td><small>{{ $row['detail'] }}</small></td>
                                        <td>
                                            @if ($row['type'] === 'cuti')
                                                <span class="badge bg-cyan text-white">Cuti</span>
                                            @else
                                                <span class="badge badge-primary">Izin</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted">Tidak ada yang cuti atau izin hari ini.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pie chart --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center flex-wrap">
                        <h5 class="card-title mb-0">Karyawan Cuti dan Izin</h5>

                        <form method="GET" action="{{ route('hrd.dashboard') }}" class="form-inline ml-auto">
                            <a href="{{ route('hrd.dashboard', ['bulan' => $chart['prev']]) }}"
                                class="btn btn-sm btn-outline-secondary mr-1" title="Bulan sebelumnya">
                                <i class="mdi mdi-chevron-left"></i>
                            </a>
                            <input type="month" name="bulan" value="{{ $chart['month'] }}"
                                class="form-control form-control-sm" onchange="this.form.submit()">
                            <a href="{{ route('hrd.dashboard', ['bulan' => $chart['next']]) }}"
                                class="btn btn-sm btn-outline-secondary ml-1" title="Bulan berikutnya">
                                <i class="mdi mdi-chevron-right"></i>
                            </a>
                        </form>
                    </div>
                    <p class="text-muted mb-3">{{ $chart['month_label'] }}</p>

                    @if ($chart['leave'] + $chart['permission'] > 0)
                        <div class="pie" style="height: 320px; position: relative;">
                            <canvas id="leavePermissionChart"></canvas>
                        </div>
                    @else
                        <div class="text-center text-muted py-5">
                            Tidak ada karyawan yang cuti atau izin pada {{ $chart['month_label'] }}.
                        </div>
                    @endif

                    <div class="text-center mt-3">
                        <span class="badge bg-cyan text-white">Cuti: {{ $chart['leave'] }} karyawan</span>
                        <span class="badge badge-primary">Izin: {{ $chart['permission'] }} karyawan</span>
                    </div>
                    <small class="text-muted d-block text-center mt-2">
                        Hanya pengajuan yang disetujui. Karyawan yang cuti dan izin pada bulan yang sama dihitung di kedua kategori.
                    </small>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>
    <script>
        $(function () {
            // Baris tabel persetujuan bisa diklik (menggantikan tombol "Proses")
            $('#approval-table tr[data-href]').on('click', function (event) {
                if ($(event.target).closest('a').length) { return; }
                window.location = $(this).data('href');
            });

            var canvas = document.getElementById('leavePermissionChart');
            if (!canvas || typeof Chart === 'undefined') { return; }

            var counts = {{ \Illuminate\Support\Js::from([$chart['leave'], $chart['permission']]) }};

            new Chart(canvas, {
                type: 'pie',
                data: {
                    labels: ['Cuti (' + counts[0] + ')', 'Izin (' + counts[1] + ')'],
                    datasets: [{
                        data: counts,
                        backgroundColor: ['#27a9e3', '#7460ee'],
                        borderColor: '#ffffff',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom' },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    var total = context.dataset.data.reduce(function (a, b) { return a + b; }, 0);
                                    var percent = total ? Math.round(context.parsed / total * 100) : 0;
                                    return ' ' + context.parsed + ' karyawan (' + percent + '%)';
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
@endpush
