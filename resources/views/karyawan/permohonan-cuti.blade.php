{{-- resources/views/karyawan/permohonan-cuti.blade.php --}}

@extends('layouts.app')

@section('title', 'Permohonan Cuti')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Permohonan Cuti
    </h2>
@endsection

@section('content')
    {{-- Memanggil komponen Livewire --}}
    @livewire('karyawan.pengajuan-cuti')
@endsection