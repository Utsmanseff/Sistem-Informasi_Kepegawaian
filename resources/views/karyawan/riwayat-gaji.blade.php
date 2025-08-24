{{-- resources/views/karyawan/riwayat-gaji.blade.php --}}

@extends('layouts.app')

@section('title', 'Riwayat Penggajian')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Riwayat Penggajian
    </h2>
@endsection

@section('content')
    {{-- Memanggil komponen Livewire --}}
    @livewire('karyawan.riwayat-gaji')
@endsection