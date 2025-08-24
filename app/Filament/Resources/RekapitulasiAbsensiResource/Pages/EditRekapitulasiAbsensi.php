<?php

namespace App\Filament\Resources\RekapitulasiAbsensiResource\Pages;

use App\Filament\Resources\RekapitulasiAbsensiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRekapitulasiAbsensi extends EditRecord
{
    protected static string $resource = RekapitulasiAbsensiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
