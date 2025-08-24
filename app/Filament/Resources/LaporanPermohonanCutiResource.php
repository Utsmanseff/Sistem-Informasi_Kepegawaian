<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LaporanPermohonanCutiResource\Pages;
use App\Models\PermohonanCuti;
use App\Models\Karyawan;
use App\Models\User;
use App\Models\JenisCuti;
use App\Enums\StatusPermohonanCutiEnum;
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
use Carbon\Carbon;
use Filament\Tables\Actions\Action; // Pastikan ini diimpor!
use Illuminate\Support\Facades\Request; // Pastikan ini diimpor!

class LaporanPermohonanCutiResource extends Resource
{
    protected static ?string $model = PermohonanCuti::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-chart-bar';
    protected static ?string $navigationGroup = 'Laporan';
    protected static ?string $navigationLabel = 'Laporan Permohonan Cuti';
    protected static ?string $pluralModelLabel = 'Laporan Permohonan Cuti';

    protected static ?string $recordTitleAttribute = 'karyawan.user.name';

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
                TextColumn::make('jenisCuti.nama')
                    ->label('Jenis Cuti')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('tanggal_mulai')
                    ->label('Tgl Mulai')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('tanggal_akhir')
                    ->label('Tgl Selesai')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('jumlah_hari')
                    ->label('Jumlah Hari')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('alasan')
                    ->label('Alasan')
                    ->searchable()
                    ->limit(50)
                    ->tooltip(fn (string $state): string => $state),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (StatusPermohonanCutiEnum $state): string => $state->getColor())
                    ->sortable(),
                TextColumn::make('tanggal_pengajuan')
                    ->label('Tgl Pengajuan')
                    ->date('d M Y H:i')
                    ->sortable(),
                TextColumn::make('disetujuiOleh.name')
                    ->label('Disetujui Oleh')
                    ->visibleOn('view')
                    ->sortable(),
                TextColumn::make('tanggal_persetujuan')
                    ->label('Tgl Persetujuan')
                    ->date('d M Y H:i')
                    ->visibleOn('view')
                    ->sortable(),
                TextColumn::make('catatan_persetujuan')
                    ->label('Catatan Persetujuan')
                    ->limit(50)
                    ->tooltip(fn (string $state): string => $state)
                    ->visibleOn('view'),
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
                SelectFilter::make('status')
                    ->label('Filter Status')
                    ->options(StatusPermohonanCutiEnum::class)
                    ->native(false)
                    ->default('Diajukan'),
                Filter::make('tanggal_cuti')
                    ->form([
                        DatePicker::make('tanggal_mulai_dari')
                            ->label('Mulai Cuti Dari'),
                        DatePicker::make('tanggal_akhir_sampai')
                            ->label('Akhir Cuti Sampai'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['tanggal_mulai_dari'],
                                fn (Builder $query, $date): Builder => $query->whereDate('tanggal_mulai', '>=', $date),
                            )
                            ->when(
                                $data['tanggal_akhir_sampai'],
                                fn (Builder $query, $date): Builder => $query->whereDate('tanggal_akhir', '<=', $date),
                            );
                    }),
                Filter::make('tanggal_pengajuan_filter')
                    ->form([
                        DatePicker::make('diajukan_dari')
                            ->label('Diajukan Dari'),
                        DatePicker::make('diajukan_sampai')
                            ->label('Diajukan Sampai'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['diajukan_dari'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['diajukan_sampai'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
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
                    ->url(function (Table $table): string { // Table $table di sini masih bisa dipertahankan sebagai tipe hint, walaupun tidak langsung dipakai
                        $currentQueryParams = request()->query();
                        $cleanedParams = array_filter($currentQueryParams, function($key) {
                            // Filter parameter internal Filament
                            return !str_starts_with($key, '_');
                        }, ARRAY_FILTER_USE_KEY);

                        // Gunakan nama route yang benar untuk laporan permohonan cuti
                        return route('reports.permohonan_cuti_pdf', $cleanedParams);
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
            'index' => Pages\ListLaporanPermohonanCutis::route('/'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['karyawan.user', 'jenisCuti']);
    }
}