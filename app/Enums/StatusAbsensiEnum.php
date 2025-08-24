<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum StatusAbsensiEnum: string implements HasLabel, HasColor
{
    case Hadir = 'Hadir';
    case Terlambat = 'Terlambat';
    case PulangCepat = 'Pulang Cepat';
    case TidakHadir = 'Tidak Hadir';
    case Cuti = 'Cuti'; 
    case Izin = 'Izin'; 
    case Sakit = 'Sakit'; 

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Hadir => 'Hadir',
            self::Terlambat => 'Terlambat',
            self::PulangCepat => 'Pulang Cepat',
            self::TidakHadir => 'Tidak Hadir',
            self::Cuti => 'Cuti',
            self::Izin => 'Izin',
            self::Sakit => 'Sakit',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Hadir => 'success',
            self::Terlambat => 'warning',
            self::PulangCepat => 'warning',
            self::TidakHadir => 'danger',
            self::Cuti => 'info',
            self::Izin => 'info',
            self::Sakit => 'gray',
        };
    }

    /**
     * Menentukan apakah status absensi dihitung sebagai 'hadir'.
     *
     * @return bool
     */
    public function isHadir(): bool
    {
        return match ($this) {
            self::Hadir, self::Terlambat, self::PulangCepat => true,
            default => false,
        };
    }
}