<?php

namespace App\Filament\Resources\PengaturanAbsensiResource\Pages;

use App\Filament\Resources\PengaturanAbsensiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPengaturanAbsensi extends EditRecord
{
    protected static string $resource = PengaturanAbsensiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
