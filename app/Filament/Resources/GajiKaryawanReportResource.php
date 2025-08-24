<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GajiKaryawanReportResource\Pages;
use App\Models\DetailPenggajian;
use App\Models\Departemen;
use App\Models\Jabatan;
use App\Models\Penggajian;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Actions\Action;

class GajiKaryawanReportResource extends Resource
{
    protected static ?string $model = DetailPenggajian::class;

    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';
    protected static ?string $navigationGroup = 'Laporan';
    protected static ?string $navigationLabel = 'Laporan Detail Gaji Karyawan';
    protected static ?int $navigationSort = 2;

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
                TextColumn::make('penggajian.periode_mulai')
                    ->label('Periode Gaji')
                    ->date('d M Y')
                    ->sortable()
                    ->formatStateUsing(fn (DetailPenggajian $record) => $record->penggajian->periode_mulai->format('d M Y') . ' - ' . $record->penggajian->periode_akhir->format('d M Y')),
                TextColumn::make('karyawan.nip')
                    ->label('NIP')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('karyawan.user.name')
                    ->label('Nama Karyawan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('karyawan.departemen.nama')
                    ->label('Departemen')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('karyawan.jabatan.nama')
                    ->label('Jabatan')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('gaji_pokok')
                    ->label('Gaji Pokok')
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
                TextColumn::make('jumlah_lembur')
                    ->label('Jumlah Lembur')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('gaji_bersih')
                    ->label('Gaji Bersih')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('slip_dibuat_pada')
                    ->label('Slip Dibuat')
                    ->date('d M Y H:i:s')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Filter::make('nama_karyawan')
                    ->form([
                        TextInput::make('name')
                            ->label('Nama Karyawan')
                            ->placeholder('Cari berdasarkan nama'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['name'],
                                fn (Builder $query, $name): Builder => $query->whereHas('karyawan.user', function ($q) use ($name) {
                                    $q->where('name', 'like', "%{$name}%");
                                })
                            );
                    }),
                SelectFilter::make('departemen_id')
                    ->label('Departemen Karyawan')
                    ->options(Departemen::pluck('nama', 'id')->toArray())
                    ->query(fn (Builder $query, array $data): Builder =>
                        $query->when($data['value'], fn (Builder $query, $value) =>
                            $query->whereHas('karyawan', fn ($q) => $q->where('departemen_id', $value))
                        )
                    ),
                SelectFilter::make('jabatan_id')
                    ->label('Jabatan Karyawan')
                    ->options(Jabatan::pluck('nama', 'id')->toArray())
                    ->query(fn (Builder $query, array $data): Builder =>
                        $query->when($data['value'], fn (Builder $query, $value) =>
                            $query->whereHas('karyawan', fn ($q) => $q->where('jabatan_id', $value))
                        )
                    ),
                SelectFilter::make('penggajian_id')
                    ->label('Periode Penggajian')
                    ->options(
                        Penggajian::all()->mapWithKeys(function ($penggajian) {
                            return [$penggajian->id => $penggajian->periode];
                        })->toArray()
                    )
                    ->searchable(),
                Filter::make('gaji_bersih')
                    ->form([
                        TextInput::make('min_gaji_bersih')
                            ->label('Gaji Bersih Min')
                            ->numeric()
                            ->hint('IDR'),
                        TextInput::make('max_gaji_bersih')
                            ->label('Gaji Bersih Max')
                            ->numeric()
                            ->hint('IDR'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['min_gaji_bersih'],
                                fn (Builder $query, $value): Builder => $query->where('gaji_bersih', '>=', $value),
                            )
                            ->when(
                                $data['max_gaji_bersih'],
                                fn (Builder $query, $value): Builder => $query->where('gaji_bersih', '<=', $value),
                            );
                    }),
                Filter::make('slip_dibuat_pada')
                    ->form([
                        DatePicker::make('dari_tanggal_slip')
                            ->label('Slip Dibuat Dari'),
                        DatePicker::make('sampai_tanggal_slip')
                            ->label('Slip Dibuat Sampai'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['dari_tanggal_slip'],
                                fn (Builder $query, $date): Builder => $query->whereDate('slip_dibuat_pada', '>=', $date),
                            )
                            ->when(
                                $data['sampai_tanggal_slip'],
                                fn (Builder $query, $date): Builder => $query->whereDate('slip_dibuat_pada', '<=', $date),
                            );
                    })
                    ->label('Tanggal Slip Dibuat'),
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

                        return route('report.daftar-gaji.pdf', $cleanedParams);
                    })
                    ->openUrlInNewTab(),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with([
                'penggajian',
                'karyawan',
                'karyawan.user',
                'karyawan.departemen',
                'karyawan.jabatan'
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGajiKaryawanReports::route('/'),
        ];
    }
}