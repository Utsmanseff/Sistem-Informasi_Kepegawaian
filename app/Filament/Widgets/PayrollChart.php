<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Penggajian;
use Carbon\Carbon;

class PayrollChart extends ChartWidget
{
    protected static ?string $heading = 'Tren Gaji Bersih Bulanan';

    protected function getType(): string
    {
        return 'line'; // 'bar', 'line', 'pie'
    }

    protected function getData(): array
    {
        $data = [];
        $labels = [];

        // Ambil data 6 bulan terakhir
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $labels[] = $month->translatedFormat('M Y'); // Untuk label bulan
            $totalBersih = Penggajian::whereYear('periode_mulai', $month->year)
                                    ->whereMonth('periode_mulai', $month->month)
                                    ->where('status', \App\Enums\StatusPenggajianEnum::Dibayar)
                                    ->sum('total_bersih');
            $data[] = $totalBersih;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Total Gaji Bersih',
                    'data' => $data,
                    'backgroundColor' => '#36A2EB', // Warna untuk bar/line
                    'borderColor' => '#36A2EB',
                ],
            ],
            'labels' => $labels,
        ];
    }
}