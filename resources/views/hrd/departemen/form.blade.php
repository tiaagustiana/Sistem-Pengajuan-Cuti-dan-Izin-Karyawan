@extends('layouts.app')

@section('title', $department->exists ? 'Edit Departemen' : 'Tambah Departemen')

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="POST"
                action="{{ $department->exists ? route('hrd.departemen.update', $department) : route('hrd.departemen.store') }}">
                @csrf
                @if ($department->exists)
                    @method('PUT')
                @endif

                <div class="form-group">
                    <label for="name">Nama</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $department->name) }}"
                        class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi</label>
                    <textarea name="description" id="description" rows="3"
                        class="form-control @error('description') is-invalid @enderror">{{ old('description', $department->description) }}</textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12 d-flex justify-content-between">
                    <a href="{{ route('hrd.departemen.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-info">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
