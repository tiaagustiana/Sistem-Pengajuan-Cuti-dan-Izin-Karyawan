@extends('layouts.app')

@section('title', 'Akses Ditolak')

@section('content')
    <div class="card">
        <div class="card-body text-center py-5">
            <h1 class="display-4 text-danger">403</h1>
            <p class="lead">{{ $exception->getMessage() ?: 'Anda tidak memiliki akses ke halaman ini.' }}</p>
            <a href="{{ route('dashboard') }}" class="btn btn-info">Kembali ke Dashboard</a>
        </div>
    </div>
@endsection
