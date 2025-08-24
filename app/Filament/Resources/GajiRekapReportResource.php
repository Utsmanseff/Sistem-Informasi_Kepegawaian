<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GajiRekapReportResource\Pages;
use App\Models\DetailPenggajian;
use App\Models\Departemen;
use App\Models\Jabatan;
use App\Models\LaporanPenggajian;
use App\Models\Penggajian;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Actions\Action;
use Illuminate\Support\Facades\DB;

class GajiRekapReportResource extends Resource
{
    // Kita akan tetap menggunakan DetailPenggajian sebagai model dasar,
    // tetapi kueri akan kita sesuaikan di getEloquentQuery.
    protected static ?string $model = LaporanPenggajian::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-chart-bar';
    protected static ?string $navigationGroup = 'Laporan';
    protected static ?string $navigationLabel = 'Laporan Rekapitulasi Gaji';
    protected static ?int $navigationSort = 3;

    public static function canCreate(): bool { return false; }
    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool { return false; }
    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool { return false; }
    public static function canDeleteAny(): bool { return false; }
    public static function canForceDelete(\Illuminate\Database\Eloquent\Model $record): bool { return false; }
    public static function canForceDeleteAny(): bool { return false; }
    public static function canReorder(): bool { return false; }
    public static function canView(\Illuminate\Database\Eloquent\Model $record): bool { return true; }

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('penggajian_periode')
                    ->label('Periode Gaji')
                    ->sortable(),
                TextColumn::make('departemen_nama')
                    ->label('Departemen')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('jabatan_nama')
                    ->label('Jabatan')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('total_gaji_pokok')
                    ->label('Total Gaji Pokok')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('total_penambah')
                    ->label('Total Penambah')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('total_pengurang')
                    ->label('Total Pengurang')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('total_lembur')
                    ->label('Total Lembur')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('total_gaji_bersih')
                    ->label('Total Gaji Bersih')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('jumlah_karyawan')
                    ->label('Jumlah Karyawan')
                    ->numeric()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('penggajian_id')
                    ->label('Periode Penggajian')
                    ->relationship('penggajian', 'id')
                    ->getOptionLabelFromRecordUsing(function ($record) {
                        return $record->periode_mulai . ' - ' . $record->periode_akhir;
                    })
                    ->searchable()
                    ->preload(),

                SelectFilter::make('departemen_id')
                    ->label('Departemen')
                    ->relationship('departemen', 'nama')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('jabatan_id')
                    ->label('Jabatan')
                    ->relationship('jabatan', 'nama')
                    ->searchable()
                    ->preload(),

                Filter::make('periode_range')
                    ->form([
                        DatePicker::make('dari_periode')
                            ->label('Periode Dari'),
                        DatePicker::make('sampai_periode')
                            ->label('Periode Sampai'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['dari_periode'],
                                fn (Builder $query, $date): Builder => 
                                    $query->whereHas('penggajian', function ($subQuery) use ($date) {
                                        $subQuery->whereDate('periode_mulai', '>=', $date);
                                    })
                            )
                            ->when(
                                $data['sampai_periode'],
                                fn (Builder $query, $date): Builder => 
                                    $query->whereHas('penggajian', function ($subQuery) use ($date) {
                                        $subQuery->whereDate('periode_akhir', '<=', $date);
                                    })
                            );
                    })
                    ->label('Filter Rentang Periode'),
            ])
            ->actions([])
            ->bulkActions([])
            ->headerActions([
                Action::make('export_pdf')
                    ->label('Cetak PDF')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->url(function (Table $table): string {
                        $currentQueryParams = request()->query();
                        $cleanedParams = array_filter($currentQueryParams, function($key) {
                            return !str_starts_with($key, '_');
                        }, ARRAY_FILTER_USE_KEY);

                        return route('report.rekap-gaji.pdf', $cleanedParams);
                    })
                    ->openUrlInNewTab(),
            ]);
    }

    public static function getTableRecordKey(\Illuminate\Database\Eloquent\Model $record): string
    {
        return $record->composite_id;
    }

    public static function getEloquentQueryLaravel12(): Builder
    {
        return parent::query();
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGajiRekapReports::route('/'),
        ];
    }
}