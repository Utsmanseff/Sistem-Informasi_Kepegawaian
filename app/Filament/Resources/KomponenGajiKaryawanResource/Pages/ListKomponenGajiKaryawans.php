<?php

namespace App\Filament\Resources\KomponenGajiKaryawanResource\Pages;

use App\Filament\Resources\KomponenGajiKaryawanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKomponenGajiKaryawans extends ListRecords
{
    protected static string $resource = KomponenGajiKaryawanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
