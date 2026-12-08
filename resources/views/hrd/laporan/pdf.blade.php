<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $report['title'] }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #222; }
        h2 { margin: 0 0 4px; }
        .meta { color: #666; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 4px 6px; text-align: left; }
        th { background: #eee; }
        .summary { margin-top: 10px; }
    </style>
</head>
<body>
    <h2>{{ config('app.name') }} - {{ $report['title'] }}</h2>
    <div class="meta">
        Periode {{ \Carbon\Carbon::parse($filters['start'])->format('d-m-Y') }}
        s/d {{ \Carbon\Carbon::parse($filters['end'])->format('d-m-Y') }}
        | Status: {{ $filters['status'] === 'all' ? 'Semua' : ucfirst($filters['status']) }}
        | Dicetak: {{ now()->format('d-m-Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                @foreach ($report['headings'] as $heading)
                    <th>{{ $heading }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($report['rows'] as $row)
                <tr>
                    @foreach ($row as $cell)
                        <td>{{ $cell }}</td>
                    @endforeach
                </tr>
            @empty
                <tr><td colspan="{{ count($report['headings']) }}">Tidak ada data pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary">
        @foreach ($report['summary'] as $label => $value)
            <strong>{{ $label }}:</strong> {{ $value }} &nbsp;&nbsp;
        @endforeach
    </div>
</body>
</html>
