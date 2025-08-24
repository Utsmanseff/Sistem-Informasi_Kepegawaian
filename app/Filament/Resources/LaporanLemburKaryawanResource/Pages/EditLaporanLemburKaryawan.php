<?php

namespace App\Filament\Resources\LaporanLemburKaryawanResource\Pages;

use App\Filament\Resources\LaporanLemburKaryawanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLaporanLemburKaryawan extends EditRecord
{
    protected static string $resource = LaporanLemburKaryawanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
