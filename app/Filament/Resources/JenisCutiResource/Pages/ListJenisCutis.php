<?php

namespace App\Filament\Resources\JenisCutiResource\Pages;

use App\Filament\Resources\JenisCutiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListJenisCutis extends ListRecords
{
    protected static string $resource = JenisCutiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
