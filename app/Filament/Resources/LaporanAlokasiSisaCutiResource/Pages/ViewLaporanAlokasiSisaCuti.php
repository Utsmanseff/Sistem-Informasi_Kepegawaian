<?php

namespace App\Filament\Resources\LaporanAlokasiSisaCutiResource\Pages;

use App\Filament\Resources\LaporanAlokasiSisaCutiResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewLaporanAlokasiSisaCuti extends ViewRecord
{
    protected static string $resource = LaporanAlokasiSisaCutiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
