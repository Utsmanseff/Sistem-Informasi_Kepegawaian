<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum StatusPermohonanCutiEnum: string implements HasLabel, HasColor
{
    case diajukan = 'diajukan';
    case disetujui = 'disetujui';
    case ditolak = 'ditolak';
    case dibatalkan = 'dibatalkan';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::diajukan => 'diajukan',
            self::disetujui => 'disetujui',
            self::ditolak => 'ditolak',
            self::dibatalkan => 'dibatalkan',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::diajukan => 'warning',
            self::disetujui => 'success',
            self::ditolak => 'danger',
            self::dibatalkan => 'gray',
        };
    }
}