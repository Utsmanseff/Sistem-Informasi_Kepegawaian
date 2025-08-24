<?php

namespace App\Filament\Resources\LaporanLemburKaryawanResource\Pages;

use App\Filament\Resources\LaporanLemburKaryawanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLaporanLemburKaryawans extends ListRecords
{
    protected static string $resource = LaporanLemburKaryawanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
