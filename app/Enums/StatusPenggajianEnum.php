<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor; // Untuk warna di Filament (opsional tapi bagus)

enum StatusPenggajianEnum: string implements HasLabel, HasColor
{
    case Draft = 'draft';
    case Diproses = 'diproses';
    case Dibayar = 'dibayar';
    case Dibatalkan = 'dibatalkan';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Diproses => 'Diproses',
            self::Dibayar => 'Dibayar',
            self::Dibatalkan => 'Dibatalkan',
        };
    }

    // Memberikan warna visual di Filament (opsional)
    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Draft => 'gray',
            self::Diproses => 'info',
            self::Dibayar => 'success',
            self::Dibatalkan => 'danger',
        };
    }

    public function getBgClass(): string
    {
        return match ($this->getColor()) {
            'gray' => 'bg-gray-100',
            'info' => 'bg-blue-100',    // Menggunakan biru untuk 'info'
            'success' => 'bg-emerald-100', // Menggunakan hijau emerald untuk 'success'
            'danger' => 'bg-red-100',   // Menggunakan merah untuk 'danger'
            default => 'bg-gray-100',   // Fallback
        };
    }

    /**
     * Get the Tailwind CSS text color class based on Filament color.
     */
    public function getTextClass(): string
    {
        return match ($this->getColor()) {
            'gray' => 'text-gray-800',
            'info' => 'text-blue-800',
            'success' => 'text-emerald-800',
            'danger' => 'text-red-800',
            default => 'text-gray-800',
        };
    }
}