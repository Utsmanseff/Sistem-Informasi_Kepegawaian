<?php

namespace App\Filament\Resources\RekapitulasiAbsensiResource\Pages;

use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Contracts\Support\Htmlable;
use App\Filament\Resources\RekapitulasiAbsensiResource;

class ListRekapitulasiAbsensis extends ListRecords
{
    protected static string $resource = RekapitulasiAbsensiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
    
    public function getTitle(): string | Htmlable
    {
        return 'Rekapitulasi Absensi Karyawan';
    }
}
