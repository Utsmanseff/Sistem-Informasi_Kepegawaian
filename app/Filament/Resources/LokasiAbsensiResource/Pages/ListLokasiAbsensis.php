<?php

namespace App\Filament\Resources\LokasiAbsensiResource\Pages;

use App\Filament\Resources\LokasiAbsensiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLokasiAbsensis extends ListRecords
{
    protected static string $resource = LokasiAbsensiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
