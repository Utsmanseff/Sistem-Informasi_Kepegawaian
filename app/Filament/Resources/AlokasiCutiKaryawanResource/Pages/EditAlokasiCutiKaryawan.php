<?php

namespace App\Filament\Resources\AlokasiCutiKaryawanResource\Pages;

use App\Filament\Resources\AlokasiCutiKaryawanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAlokasiCutiKaryawan extends EditRecord
{
    protected static string $resource = AlokasiCutiKaryawanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
