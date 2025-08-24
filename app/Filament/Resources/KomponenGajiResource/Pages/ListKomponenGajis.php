<?php

namespace App\Filament\Resources\KomponenGajiResource\Pages;

use App\Filament\Resources\KomponenGajiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKomponenGajis extends ListRecords
{
    protected static string $resource = KomponenGajiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
