<form method="GET" class="form-inline mb-3">
    <input type="text" name="q" value="{{ request('q') }}" class="form-control mr-2 mb-2"
        placeholder="Cari nama / NIK">

    <select name="department_id" class="form-control mr-2 mb-2">
        <option value="">Semua departemen</option>
        @foreach ($departments as $department)
            <option value="{{ $department->id }}" @selected(request('department_id') == $department->id)>
                {{ $department->name }}
            </option>
        @endforeach
    </select>

    <select name="status" class="form-control mr-2 mb-2">
        @foreach (['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'cancelled' => 'Dibatalkan', 'all' => 'Semua status'] as $value => $label)
            <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
        @endforeach
    </select>

    <button type="submit" class="btn btn-info mb-2 mr-2">Filter</button>
    <a href="{{ url()->current() }}" class="btn btn-secondary mb-2">Reset</a>
</form>
