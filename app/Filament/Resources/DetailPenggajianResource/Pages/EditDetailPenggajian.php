<?php

namespace App\Filament\Resources\DetailPenggajianResource\Pages;

use App\Filament\Resources\DetailPenggajianResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDetailPenggajian extends EditRecord
{
    protected static string $resource = DetailPenggajianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
