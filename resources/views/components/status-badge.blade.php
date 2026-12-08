@props(['status'])

@php
    $map = [
        'pending'   => ['warning',   'Menunggu'],
        'approved'  => ['success',   'Disetujui'],
        'rejected'  => ['danger',    'Ditolak'],
        'cancelled' => ['secondary', 'Dibatalkan'],
    ];
    [$color, $label] = $map[$status] ?? ['light', ucfirst($status)];
@endphp

<span class="badge badge-{{ $color }}" style="font-size: 14px;">{{ $label }}</span>
