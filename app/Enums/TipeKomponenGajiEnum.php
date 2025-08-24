<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum TipeKomponenGajiEnum: string implements HasLabel
{
    case Penambah = 'penambah';
    case Pengurang = 'pengurang';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Penambah => 'Penambah (Earning)',
            self::Pengurang => 'Pengurang (Deduction)',
        };
    }
}