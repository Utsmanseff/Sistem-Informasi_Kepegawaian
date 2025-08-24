<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Karyawan;
use App\Models\Absensi;
use Carbon\Carbon;

class DashboardAbsensi extends Component
{
    public $totalKaryawan;
    public $tidakHadirHariIni;
    public $hadirHariIni;

    public function mount()
    {
        $today = Carbon::today();

        $this->totalKaryawan = Karyawan::count();

        $this->tidakHadirHariIni = Absensi::whereDate('waktu_masuk', $today)
                                       ->whereIn('status_absensi', ['Cuti', 'Izin', 'Sakit', 'Tidak Hadir'])
                                       ->count();

        $this->hadirHariIni = Absensi::whereDate('waktu_masuk', $today)
                                       ->whereIn('status_absensi', ['Hadir', 'Terlambat', 'Pulang Cepat'])
                                       ->count();
    }

    public function render()
    {
        return view('dashboard', [
            'totalKaryawan' => $this->totalKaryawan,
            'tidakHadirHariIni' => $this->tidakHadirHariIni,
            'hadirHariIni' => $this->hadirHariIni,
        ])->layout('layouts.app');
    }
}