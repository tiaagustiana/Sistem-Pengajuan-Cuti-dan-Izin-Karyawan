@extends('layouts.app')

@section('title', 'Edit Pengajuan Cuti')

@section('content')
    @include('karyawan.cuti._form', ['leaveRequest' => $leaveRequest])
@endsection
