<?php

namespace App\Filament\Resources\GajiRekapReportResource\Pages;

use App\Filament\Resources\GajiRekapReportResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGajiRekapReports extends ListRecords
{
    protected static string $resource = GajiRekapReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
