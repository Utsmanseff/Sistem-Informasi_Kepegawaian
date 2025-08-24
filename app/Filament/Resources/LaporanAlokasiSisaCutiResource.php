<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LaporanAlokasiSisaCutiResource\Pages;
use App\Models\AlokasiCutiKaryawan; // <-- Model AlokasiCutiKaryawan
use App\Models\Karyawan; // Diperlukan untuk filter
use App\Models\JenisCuti; // Diperlukan untuk filter
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Actions\Action; // Untuk tombol Export PDF
use Illuminate\Support\Facades\Request; // Untuk mengambil query params

class LaporanAlokasiSisaCutiResource extends Resource
{
    protected static ?string $model = AlokasiCutiKaryawan::class; // <-- Gunakan model AlokasiCutiKaryawan

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days'; // Ikon yang relevan
    protected static ?string $navigationGroup = 'Laporan';
    protected static ?string $navigationLabel = 'Laporan Alokasi & Sisa Cuti';
    protected static ?string $pluralModelLabel = 'Laporan Alokasi & Sisa Cuti';

    // Title attribute untuk view/edit record, ini tidak terlalu krusial untuk laporan
    protected static ?string $recordTitleAttribute = 'karyawan.user.name';

    public static function form(Form $form): Form
    {
        return $form->schema([
            // Tidak perlu form input untuk laporan
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('karyawan.user.name') // Dari relasi karyawan ke user
                    ->label('Nama Karyawan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('karyawan.nip') // Dari relasi karyawan
                    ->label('NIP')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('jenisCuti.nama') // Dari relasi jenisCuti
                    ->label('Jenis Cuti')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('jumlah_hari')
                    ->label('Jumlah Alokasi')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('hari_terpakai')
                    ->label('Hari Terpakai')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('sisa_hari') // Menggunakan accessor getSisaHariAttribute() dari model
                    ->label('Sisa Hari')
                    ->numeric()
                    ->color(fn (int $state): string => $state < 0 ? 'danger' : 'success') // Beri warna jika minus
                    ->sortable(query: function (Builder $query, string $direction): Builder {
                        // Custom sort for accessor. Might need specific handling if database level sorting is required.
                        // For a simple report, sorting by 'jumlah_hari - hari_terpakai' might be enough
                        return $query->orderByRaw('(jumlah_hari - hari_terpakai) ' . $direction);
                    }),
                TextColumn::make('tahun_berlaku')
                    ->label('Tahun')
                    ->sortable()
                    ->badge(), // Tampilkan sebagai badge
            ])
            ->filters([
                SelectFilter::make('karyawan_id')
                    ->label('Filter Karyawan')
                    ->options(
                        Karyawan::select('karyawan.id', 'users.name', 'karyawan.nip')
                                ->join('users', 'karyawan.user_id', '=', 'users.id')
                                ->orderBy('users.name')
                                ->get()
                                ->mapWithKeys(fn ($karyawan) => [$karyawan->id => "{$karyawan->name} ({$karyawan->nip})"])
                                ->toArray()
                    )
                    ->searchable()
                    ->preload(),
                SelectFilter::make('jenis_cuti_id')
                    ->label('Filter Jenis Cuti')
                    ->relationship('jenisCuti', 'nama')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('tahun_berlaku')
                    ->label('Filter Tahun')
                    ->options(function () {
                        // Dapatkan tahun unik dari data alokasi cuti yang ada
                        return AlokasiCutiKaryawan::select('tahun_berlaku')
                            ->distinct()
                            ->orderBy('tahun_berlaku', 'desc')
                            ->pluck('tahun_berlaku', 'tahun_berlaku')
                            ->toArray();
                    })
                    ->native(false)
                    ->preload(),
            ])
            ->actions([
                //
            ])
            ->bulkActions([
                //
            ])
            ->headerActions([
                Action::make('export_pdf')
                    ->label('Cetak PDF')
                    ->color('danger')
                    ->icon('heroicon-o-document-arrow-down')
                    ->url(function (Table $table): string {
                        $currentQueryParams = request()->query();
                        $cleanedParams = array_filter($currentQueryParams, function($key) {
                            return !str_starts_with($key, '_');
                        }, ARRAY_FILTER_USE_KEY);

                        // Nama route untuk laporan alokasi & sisa cuti PDF
                        return route('reports.alokasi_sisa_cuti_pdf', $cleanedParams);
                    })
                    ->openUrlInNewTab(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLaporanAlokasiSisaCutis::route('/'),
            // 'view' => Pages\ViewLaporanAlokasiSisaCuti::class, // Halaman View jika diperlukan
        ];
    }

    // Menonaktifkan aksi create, edit, delete untuk halaman laporan
    public static function canCreate(): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        // Eager load relasi untuk menghindari N+1 problem
        return parent::getEloquentQuery()->with(['karyawan.user', 'jenisCuti']);
    }
}