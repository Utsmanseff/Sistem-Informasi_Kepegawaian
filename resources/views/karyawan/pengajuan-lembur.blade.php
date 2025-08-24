{{-- resources/views/karyawan/pengajuan-lembur.blade.php --}}

@extends('layouts.app')

@section('title', 'Pengajuan Lembur')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Pengajuan Lembur
    </h2>
@endsection

@section('content')
    {{-- Memanggil komponen Livewire --}}
    @livewire('karyawan.pengajuan-lembur')
@endsection