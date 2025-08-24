<?php

namespace App\Filament\Resources\LaporanAbsensiResource\Pages;

use App\Filament\Resources\LaporanAbsensiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLaporanAbsensi extends EditRecord
{
    protected static string $resource = LaporanAbsensiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
