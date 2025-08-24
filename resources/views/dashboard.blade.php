{{-- resources/views/dashboard.blade.php --}}

@extends('layouts.app')

@section('title', 'Dashboard Absensi Karyawan')

@section('header')
    <h1 class="font-semibold text-xl text-emerald-200 leading-tight">
        Panel Absensi Karyawan
    </h1>
@endsection

@section('content')
    <div class="py-6 sm:py-8 lg:py-10">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-slate-800 overflow-hidden shadow-xl sm:rounded-lg p-6 border border-emerald-700/30">
            <h2 class="text-2xl font-bold text-emerald-300 mb-6">Informasi Utama Absensi</h2>
            @livewire('karyawan.absensi-checker')

            <div class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-slate-700 rounded-lg shadow-md p-5 border border-emerald-600/50">
                    <p class="text-emerald-300 text-sm font-medium">Total Karyawan</p>
                    <p class="text-white text-3xl font-bold mt-1 counter" data-target="{{ $totalKaryawan }}">{{ $totalKaryawan }}</p>
                </div>
                <div class="bg-slate-700 rounded-lg shadow-md p-5 border border-emerald-600/50">
                    <p class="text-emerald-300 text-sm font-medium">Absen Hari Ini</p>
                    {{-- Ganti properti absenHariIni dengan tidakHadirHariIni --}}
                    <p class="text-red-400 text-3xl font-bold mt-1 counter" data-target="{{ $tidakHadirHariIni }}">{{ $tidakHadirHariIni }}</p>
                </div>
                <div class="bg-slate-700 rounded-lg shadow-md p-5 border border-emerald-600/50">
                    <p class="text-emerald-300 text-sm font-medium">Hadir Hari Ini</p>
                    <p class="text-green-400 text-3xl font-bold mt-1 counter" data-target="{{ $hadirHariIni }}">{{ $hadirHariIni }}</p>
                </div>
            </div>

            <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-6" x-data="dashboard">
                {{-- Tambahan area dashboard lainnya --}}
            </div>

        </div>
    </div>
</div>  
@endsection