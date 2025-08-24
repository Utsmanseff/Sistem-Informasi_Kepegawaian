<?php

namespace App\Filament\Resources\LaporanPermohonanCutiResource\Pages;

use App\Filament\Resources\LaporanPermohonanCutiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLaporanPermohonanCutis extends ListRecords
{
    protected static string $resource = LaporanPermohonanCutiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
