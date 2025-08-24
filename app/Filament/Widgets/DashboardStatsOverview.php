<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Karyawan;
use App\Models\Penggajian;
use Carbon\Carbon;

class DashboardStatsOverview extends BaseWidget
{

    protected function getStats(): array
    {
        $currentMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $totalKaryawan = Karyawan::count();
        $penggajianBulanIni = Penggajian::whereBetween('periode_mulai', [$currentMonth, $endOfMonth])
                                        ->orWhereBetween('periode_akhir', [$currentMonth, $endOfMonth])
                                        ->where('status', \App\Enums\StatusPenggajianEnum::Dibayar)
                                        ->first(); // Ambil satu record penggajian untuk bulan ini

        $totalGajiBersihBulanIni = $penggajianBulanIni ? $penggajianBulanIni->total_bersih : 0;

        return [
            Stat::make('Total Karyawan', $totalKaryawan)
                ->description('Jumlah karyawan aktif')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success'),
            Stat::make('Gaji Bersih Bulan Ini', 'Rp ' . number_format($totalGajiBersihBulanIni, 0, ',', '.'))
                ->description('Total gaji bersih yang dibayarkan')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('info'),
            Stat::make('Penggajian Status', $penggajianBulanIni ? $penggajianBulanIni->status->getLabel() : 'Belum Diproses')
                 ->description('Status penggajian bulan ini')
                 ->descriptionIcon($penggajianBulanIni && $penggajianBulanIni->status === \App\Enums\StatusPenggajianEnum::Dibayar ? 'heroicon-m-check-circle' : 'heroicon-m-exclamation-circle')
                 ->color($penggajianBulanIni && $penggajianBulanIni->status === \App\Enums\StatusPenggajianEnum::Dibayar ? 'success' : 'warning'),
            Stat::make('📋 Halaman Absensi', 'Akses')
                ->description('Kelola absensi dan kehadiran')
                ->descriptionIcon('heroicon-m-finger-print')
                ->color('warning')
                ->url('/dashboard')
                ->extraAttributes(['class' => 'cursor-pointer hover:shadow-lg transition-all']),
        ];
    }
}