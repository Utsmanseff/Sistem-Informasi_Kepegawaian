<?php

namespace App\Filament\Resources\JenisCutiResource\Pages;

use App\Filament\Resources\JenisCutiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditJenisCuti extends EditRecord
{
    protected static string $resource = JenisCutiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
