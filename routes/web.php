<?php

use Illuminate\Http\Request;
use App\Livewire\DashboardAbsensi;
use Illuminate\Support\Facades\Route;
use App\Livewire\Karyawan\AbsensiChecker;
use App\Livewire\Karyawan\RiwayatAbsensi;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return view('welcome');
});



Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', DashboardAbsensi::class)
    ->name('dashboard');
    Route::get('/absensi-karyawan', AbsensiChecker::class)->name('absensi.index');
    Route::get('/riwayat-absensi', function () {
        return view('karyawan.riwayat-absensi'); 
    })->name('karyawan.riwayat-absensi');
    Route::get('/permohonan-cuti', function () {
        return view('karyawan.permohonan-cuti'); 
    })->name('karyawan.permohonan-cuti');
    Route::get('/pengajuan-lembur', function () {
        return view('karyawan.pengajuan-lembur'); 
    })->name('karyawan.pengajuan-lembur');
    Route::get('/riwayat-gaji', function () {
        return view('karyawan.riwayat-gaji');
    })->name('karyawan.riwayat-gaji');

    //Report Routes
    Route::get('/report/daftar-karyawan-pdf', [ReportController::class, 'exportDaftarKaryawanPdf'])
    ->name('report.daftar-karyawan.pdf');
    Route::get('/report/daftar-gaji-pdf', [ReportController::class, 'exportDaftarGajiPdf'])
    ->name('report.daftar-gaji.pdf');
    Route::get('reports/rekap-gaji/pdf', [ReportController::class, 'exportRekapGajiPdf'])
    ->name('report.rekap-gaji.pdf');
    Route::get('/reports/absensi-detail/pdf', [ReportController::class, 'exportAbsensiDetailPdf'])->name('report.absensi-detail-pdf');
    Route::get('/report/rekapitulasi-absensi/pdf', [ReportController::class, 'rekapitulasiAbsensiPdf'])->name('report.rekapitulasi-absensi.pdf');
    Route::get('/reports/permohonan-cuti-pdf', [ReportController::class, 'exportPermohonanCutiPdf'])
    ->name('reports.permohonan_cuti_pdf');
    Route::get('/reports/alokasi-sisa-cuti-pdf', [ReportController::class, 'exportAlokasiSisaCutiPdf'])
    ->name('reports.alokasi_sisa_cuti_pdf');
    Route::get('/reports/lembur-karyawan-pdf', [ReportController::class, 'exportLemburKaryawanPdf'])
    ->name('reports.lembur_karyawan_pdf');
});
