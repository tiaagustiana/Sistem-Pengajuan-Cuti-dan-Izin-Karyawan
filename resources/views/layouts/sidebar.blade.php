@php
    $menu = auth()->user()->isHrd()
        ? [
            ['label' => 'Dashboard', 'icon' => 'mdi-view-dashboard', 'route' => 'hrd.dashboard'],
            [
                'label' => 'Persetujuan',
                'icon' => 'mdi-checkbox-marked-circle-outline',
                'children' => [
                    ['label' => 'Persetujuan Cuti', 'route' => 'hrd.cuti.index'],
                    ['label' => 'Persetujuan Izin', 'route' => 'hrd.izin.index'],
                ]
            ],
            ['label' => 'Departemen', 'icon' => 'mdi-domain', 'route' => 'hrd.departemen.index'],
            ['label' => 'Karyawan', 'icon' => 'mdi-account-multiple', 'route' => 'hrd.karyawan.index'],
            ['label' => 'Jenis Cuti', 'icon' => 'mdi-tag-multiple', 'route' => 'hrd.jenis-cuti.index'],
            ['label' => 'Saldo Cuti', 'icon' => 'mdi-wallet', 'route' => 'hrd.saldo.index'],
            ['label' => 'Laporan', 'icon' => 'mdi-chart-bar', 'route' => 'hrd.laporan.index'],
        ]
        : [
            ['label' => 'Dashboard', 'icon' => 'mdi-view-dashboard', 'route' => 'karyawan.dashboard'],
            [
                'label' => 'Pengajuan',
                'icon' => 'mdi-file-document',
                'children' => [
                    ['label' => 'Cuti', 'route' => 'karyawan.cuti.create'],
                    ['label' => 'Izin', 'route' => 'karyawan.izin.create'],
                ]
            ],
            [
                'label' => 'Riwayat',
                'icon' => 'mdi-history',
                'children' => [
                    ['label' => 'Cuti', 'route' => 'karyawan.cuti.index'],
                    ['label' => 'Izin', 'route' => 'karyawan.izin.index'],
                ]
            ],
            // ['label' => 'Profil Saya', 'icon' => 'mdi-account-circle', 'route' => 'profil.edit'],
        ];
@endphp

<aside class="left-sidebar" data-sidebarbg="skin5">
    <div class="scroll-sidebar">
        <nav class="sidebar-nav">
            <ul id="sidebarnav" class="p-t-30">
                @foreach ($menu as $item)
                    @if (isset($item['children']))
                        <!-- Menu dengan Dropdown -->
                        <li class="sidebar-item">
                            <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)"
                                aria-expanded="false">
                                <i class="mdi {{ $item['icon'] }}"></i>
                                <span class="hide-menu">{{ $item['label'] }}</span>
                            </a>
                            <ul aria-expanded="false" class="collapse first-level">
                                @foreach ($item['children'] as $child)
                                    <li class="sidebar-item">
                                        <a href="{{ route($child['route']) }}" class="sidebar-link">
                                            <i class="mdi mdi-minus"></i>
                                            <span class="hide-menu">{{ $child['label'] }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    @else
                        <!-- Menu Biasa (Tanpa Dropdown) -->
                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark" href="{{ route($item['route']) }}"
                                aria-expanded="false">
                                <i class="mdi {{ $item['icon'] }}"></i>
                                <span class="hide-menu">{{ $item['label'] }}</span>
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </nav>
    </div>
</aside>
