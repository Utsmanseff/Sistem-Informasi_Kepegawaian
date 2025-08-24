{{-- resources/views/karyawan/riwayat-absensi.blade.php --}}

@extends('layouts.app') 

@section('title', 'Riwayat Absensi Saya') 

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Riwayat Absensi Saya
    </h2>
@endsection

@section('content')
    @livewire('karyawan.riwayat-absensi')
@endsection