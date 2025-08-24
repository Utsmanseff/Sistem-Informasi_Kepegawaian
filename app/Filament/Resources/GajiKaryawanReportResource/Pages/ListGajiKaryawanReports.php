<?php

namespace App\Filament\Resources\GajiKaryawanReportResource\Pages;

use App\Filament\Resources\GajiKaryawanReportResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGajiKaryawanReports extends ListRecords
{
    protected static string $resource = GajiKaryawanReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
