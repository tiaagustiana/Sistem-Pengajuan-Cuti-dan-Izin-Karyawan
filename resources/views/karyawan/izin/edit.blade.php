@extends('layouts.app')

@section('title', 'Edit Pengajuan Izin')

@section('content')
    @include('karyawan.izin._form', ['permissionRequest' => $permissionRequest])
@endsection
