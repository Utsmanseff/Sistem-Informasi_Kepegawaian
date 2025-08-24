<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel; // Import trait ini untuk Filament
use Filament\Support\Contracts\HasColor;

enum JenisKelaminEnum: string implements HasLabel, HasColor
{
    case LakiLaki = 'L';
    case Perempuan = 'P';

    // Implementasi HasLabel untuk tampilan di Filament
    public function getLabel(): ?string
    {
        return match ($this) {
            self::LakiLaki => 'Laki-laki',
            self::Perempuan => 'Perempuan',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::LakiLaki => 'info',
            self::Perempuan => 'success',
        };
    }
}