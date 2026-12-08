{{-- @extends('layouts.app')

@section('title', 'Ajukan Cuti')

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('karyawan.cuti.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label for="leave_type_id">Jenis Cuti</label>
                    <select name="leave_type_id" id="leave_type_id"
                        class="form-control @error('leave_type_id') is-invalid @enderror" required>
                        <option value="">-- Pilih jenis cuti --</option>
                        @foreach ($types as $type)
                            <option value="{{ $type->id }}"
                                data-attachment="{{ $type->requires_attachment ? 1 : 0 }}"
                                @selected(old('leave_type_id') == $type->id)>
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
                            value="{{ old('start_date') }}"
                            class="form-control @error('start_date') is-invalid @enderror" required>
                        @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="end_date">Tanggal Selesai</label>
                        <input type="date" name="end_date" id="end_date" min="{{ now()->toDateString() }}"
                            value="{{ old('end_date') }}"
                            class="form-control @error('end_date') is-invalid @enderror" required>
                        @error('end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="reason">Alasan</label>
                    <textarea name="reason" id="reason" rows="3"
                        class="form-control @error('reason') is-invalid @enderror" required>{{ old('reason') }}</textarea>
                    @error('reason')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label for="attachment">
                        Lampiran <span id="attachment-required" class="text-danger" style="display:none">* wajib untuk jenis cuti ini</span>
                    </label>
                    <input type="file" name="attachment" id="attachment"
                        class="form-control-file @error('attachment') is-invalid @enderror">
                    <small class="form-text text-muted">PDF, JPG, atau PNG. Maksimal 2 MB.</small>
                    @error('attachment')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <small class="form-text text-muted mb-3">
                    Total hari dihitung otomatis (hari kerja saja, tidak termasuk Sabtu, Minggu, dan libur nasional).
                </small>

                <button type="submit" class="btn btn-info">Kirim Pengajuan</button>
                <a href="{{ route('karyawan.cuti.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function () {
            function toggleAttachment() {
                var needed = $('#leave_type_id option:selected').data('attachment') == 1;
                $('#attachment').prop('required', needed);
                $('#attachment-required').toggle(needed);
            }
            $('#leave_type_id').on('change', toggleAttachment);
            toggleAttachment();
        });
    </script>
@endpush --}}
@extends('layouts.app')

@section('title', 'Ajukan Cuti')

@section('content')
    @include('karyawan.cuti._form', ['leaveRequest' => null])
@endsection
