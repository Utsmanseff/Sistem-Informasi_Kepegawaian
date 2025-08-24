<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LaporanLemburKaryawanResource\Pages;
use App\Models\Lembur; // <-- Gunakan model Lembur
use App\Models\Karyawan; // Diperlukan untuk filter
use App\Enums\StatusLemburEnum; // <-- Enum StatusLemburEnum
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
use Carbon\Carbon; // Untuk format tanggal

class LaporanLemburKaryawanResource extends Resource
{
    protected static ?string $model = Lembur::class; // <-- Model Lembur

    protected static ?string $navigationIcon = 'heroicon-o-clock'; // Ikon yang relevan
    protected static ?string $navigationGroup = 'Laporan';
    protected static ?string $navigationLabel = 'Laporan Lembur Karyawan';
    protected static ?string $pluralModelLabel = 'Laporan Lembur Karyawan';

    protected static ?string $recordTitleAttribute = 'karyawan.user.name'; // Untuk pencarian global

    // Menonaktifkan formulir Create, Edit, Delete
    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('karyawan.user.name')
                    ->label('Nama Karyawan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('karyawan.nip')
                    ->label('NIP')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('tanggal_lembur')
                    ->label('Tanggal Lembur')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('waktu_mulai')
                    ->label('Waktu Mulai')
                    ->dateTime('H:i') // Hanya tampilkan jam & menit
                    ->sortable(),
                TextColumn::make('waktu_selesai')
                    ->label('Waktu Selesai')
                    ->dateTime('H:i') // Hanya tampilkan jam & menit
                    ->sortable(),
                TextColumn::make('total_jam')
                    ->label('Total Jam')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('deskripsi_pekerjaan')
                    ->label('Deskripsi Pekerjaan')
                    ->searchable()
                    ->limit(50)
                    ->tooltip(fn (string $state): string => $state),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (StatusLemburEnum $state): string => $state->getColor()) // Menggunakan getColor dari enum
                    ->sortable(),
                TextColumn::make('jumlah_bayar')
                    ->label('Jumlah Bayar')
                    ->money('IDR') // Format sebagai mata uang
                    ->sortable(),
                TextColumn::make('disetujuiOleh.name')
                    ->label('Disetujui Oleh')
                    ->visibleOn('view') // Hanya tampilkan di view detail jika ada
                    ->sortable(),
                TextColumn::make('tanggal_persetujuan')
                    ->label('Tgl Persetujuan')
                    ->date('d M Y H:i')
                    ->visibleOn('view') // Hanya tampilkan di view detail jika ada
                    ->sortable(),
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
                SelectFilter::make('status')
                    ->label('Filter Status')
                    ->options(StatusLemburEnum::class) // Menggunakan enum untuk opsi
                    ->native(false)
                    ->default('diajukan'), 
                Filter::make('tanggal_lembur')
                    ->form([
                        DatePicker::make('dari_tanggal')
                            ->label('Dari Tanggal Lembur'),
                        DatePicker::make('sampai_tanggal')
                            ->label('Sampai Tanggal Lembur'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['dari_tanggal'],
                                fn (Builder $query, $date): Builder => $query->whereDate('tanggal_lembur', '>=', $date),
                            )
                            ->when(
                                $data['sampai_tanggal'],
                                fn (Builder $query, $date): Builder => $query->whereDate('tanggal_lembur', '<=', $date),
                            );
                    }),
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

                        // Nama route untuk laporan lembur karyawan PDF
                        return route('reports.lembur_karyawan_pdf', $cleanedParams);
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
            'index' => Pages\ListLaporanLemburKaryawans::route('/'),
        ];
    }

    // Menonaktifkan halaman create/edit/delete secara eksplisit
    public static function canCreate(): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        // Eager load relasi untuk kolom yang ditampilkan
        return parent::getEloquentQuery()->with(['karyawan.user', 'disetujuiOleh']);
    }
}