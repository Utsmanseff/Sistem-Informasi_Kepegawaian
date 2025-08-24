<?php

namespace App\Filament\Resources\KaryawanReportResource\Pages;

use App\Filament\Resources\KaryawanReportResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKaryawanReport extends EditRecord
{
    protected static string $resource = KaryawanReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
