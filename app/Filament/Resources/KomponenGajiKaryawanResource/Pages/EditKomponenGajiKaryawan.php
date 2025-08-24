<?php

namespace App\Filament\Resources\KomponenGajiKaryawanResource\Pages;

use App\Filament\Resources\KomponenGajiKaryawanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKomponenGajiKaryawan extends EditRecord
{
    protected static string $resource = KomponenGajiKaryawanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
