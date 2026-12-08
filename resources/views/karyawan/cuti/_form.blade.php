@php $editing = $leaveRequest !== null; @endphp

<div class="card">
    <div class="card-body">
        @if ($editing)
            <div class="alert alert-info">
                Anda sedang mengedit pengajuan yang masih menunggu persetujuan.
                Setelah disimpan, statusnya tetap menunggu.
            </div>
        @endif

        <form method="POST"
            action="{{ $editing ? route('karyawan.cuti.update', $leaveRequest) : route('karyawan.cuti.store') }}"
            enctype="multipart/form-data">
            @csrf
            @if ($editing)
                @method('PUT')
            @endif

            <div class="form-group">
                <label for="leave_type_id">Jenis Cuti</label>
                <select name="leave_type_id" id="leave_type_id"
                    class="form-control @error('leave_type_id') is-invalid @enderror" required>
                    <option value="">-- Pilih jenis cuti --</option>
                    @foreach ($types as $type)
                        <option value="{{ $type->id }}"
                            data-attachment="{{ $type->requires_attachment ? 1 : 0 }}"
                            @selected(old('leave_type_id', $leaveRequest?->leave_type_id) == $type->id)>
                            {{ $type->name }}
                            @if ($available[$type->id] === null)
                                (tanpa batas kuota)
                            @else
                                (sisa {{ $available[$type->id] }} hari)
                            @endif
                        </option>
                    @endforeach
                </select>
                @error('leave_type_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="row">
                <div class="col-md-6 form-group">
                    <label for="start_date">Tanggal Mulai</label>
                    <input type="date" name="start_date" id="start_date" min="{{ now()->toDateString() }}"
                        value="{{ old('start_date', $leaveRequest?->start_date?->toDateString()) }}"
                        class="form-control @error('start_date') is-invalid @enderror" required>
                    @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 form-group">
                    <label for="end_date">Tanggal Selesai</label>
                    <input type="date" name="end_date" id="end_date" min="{{ now()->toDateString() }}"
                        value="{{ old('end_date', $leaveRequest?->end_date?->toDateString()) }}"
                        class="form-control @error('end_date') is-invalid @enderror" required>
                    @error('end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-group">
                <label for="reason">Alasan</label>
                <textarea name="reason" id="reason" rows="3"
                    class="form-control @error('reason') is-invalid @enderror" required>{{ old('reason', $leaveRequest?->reason) }}</textarea>
                @error('reason')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="attachment">
                    Lampiran <span id="attachment-required" class="text-danger" style="display:none">* wajib untuk jenis cuti ini</span>
                </label>
                @if ($editing && $leaveRequest->attachment_path)
                    <div class="mb-2">
                        Lampiran saat ini:
                        <a href="{{ route('karyawan.cuti.attachment', $leaveRequest) }}" target="_blank">Lihat lampiran</a>
                        <small class="text-muted">(unggah file baru untuk menggantinya)</small>
                    </div>
                @endif
                <input type="file" name="attachment" id="attachment"
                    class="form-control-file @error('attachment') is-invalid @enderror">
                <small class="form-text text-muted">PDF, JPG, atau PNG. Maksimal 2 MB.</small>
                @error('attachment')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <small class="form-text text-muted mb-3">
                Total hari dihitung otomatis (hari kerja saja, tidak termasuk Sabtu, Minggu, dan libur nasional).
            </small>

            <button type="submit" class="btn btn-info">{{ $editing ? 'Simpan Perubahan' : 'Kirim Pengajuan' }}</button>
            <a href="{{ $editing ? route('karyawan.cuti.show', $leaveRequest) : route('karyawan.cuti.index') }}"
                class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

@push('scripts')
    <script>
        $(function () {
            var hasExisting = {{ ($editing && $leaveRequest->attachment_path) ? 'true' : 'false' }};

            function toggleAttachment() {
                var needed = $('#leave_type_id option:selected').data('attachment') == 1;
                $('#attachment').prop('required', needed && !hasExisting);
                $('#attachment-required').toggle(needed && !hasExisting);
            }
            $('#leave_type_id').on('change', toggleAttachment);
            toggleAttachment();
        });
    </script>
@endpush
