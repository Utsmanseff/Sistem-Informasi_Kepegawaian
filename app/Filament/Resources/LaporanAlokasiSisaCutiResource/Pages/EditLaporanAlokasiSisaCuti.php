<?php

namespace App\Filament\Resources\LaporanAlokasiSisaCutiResource\Pages;

use App\Filament\Resources\LaporanAlokasiSisaCutiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLaporanAlokasiSisaCuti extends EditRecord
{
    protected static string $resource = LaporanAlokasiSisaCutiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
