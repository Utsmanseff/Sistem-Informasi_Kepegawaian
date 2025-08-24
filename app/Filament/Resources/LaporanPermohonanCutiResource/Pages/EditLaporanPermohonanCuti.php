<?php

namespace App\Filament\Resources\LaporanPermohonanCutiResource\Pages;

use App\Filament\Resources\LaporanPermohonanCutiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLaporanPermohonanCuti extends EditRecord
{
    protected static string $resource = LaporanPermohonanCutiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
