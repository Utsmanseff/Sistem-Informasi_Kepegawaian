<?php

namespace App\Filament\Resources\KomponenGajiResource\Pages;

use App\Filament\Resources\KomponenGajiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKomponenGaji extends EditRecord
{
    protected static string $resource = KomponenGajiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
