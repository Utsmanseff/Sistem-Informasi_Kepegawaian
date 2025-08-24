<?php

namespace App\Filament\Resources;

use App\Models\Absensi;
use App\Models\Karyawan;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\LokasiAbsensi;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Filament\Tables\Filters\Filter;
use Illuminate\Support\Facades\Log;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\LaporanAbsensiResource\Pages;

class LaporanAbsensiResource extends Resource
{
    protected static ?string $model = Absensi::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationGroup = 'Laporan';
    protected static ?string $navigationLabel = 'Laporan Absensi Detail';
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
                TextColumn::make('karyawan.user.name')
                    ->label('Nama Karyawan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('karyawan.nip')
                    ->label('NIP')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('waktu_masuk')
                    ->label('Waktu Masuk')
                    ->dateTime('d M Y, H:i:s')
                    ->sortable(),
                TextColumn::make('waktu_keluar')
                    ->label('Waktu Keluar')
                    ->formatStateUsing(fn (?string $state): string => $state ? \Carbon\Carbon::parse($state)->format('d M Y, H:i:s') : 'Belum Keluar')
                    ->sortable(),
                TextColumn::make('total_jam_kerja')
                    ->label('Total Jam Kerja')
                    ->default('N/A')
                    ->getStateUsing(function ($record) {
                        if ($record->waktu_masuk && $record->waktu_keluar) {
                            $waktuMasuk = \Carbon\Carbon::parse($record->waktu_masuk);
                            $waktuKeluar = \Carbon\Carbon::parse($record->waktu_keluar);

                            // Pastikan waktu keluar lebih besar dari waktu masuk
                            if ($waktuKeluar->lessThan($waktuMasuk)) {
                                return 'Tidak Valid';
                            }

                            $totalDetik = $waktuMasuk->diffInSeconds($waktuKeluar);
                            
                            $jam = floor($totalDetik / 3600);
                            $sisaDetik = $totalDetik % 3600;
                            $menit = floor($sisaDetik / 60);

                            // Logika kondisional untuk format tampilan
                            if ($jam > 0) {
                                return "{$jam} jam {$menit} menit";
                            } else {
                                return "{$menit} menit";
                            }
                        }

                        return 'N/A';
                    }),
                TextColumn::make('status_absensi')
                    ->label('Status Absensi')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Hadir' => 'success',
                        'Terlambat' => 'warning',
                        'Pulang Cepat' => 'info',
                        'Tidak Hadir' => 'danger',
                        'Izin' => 'primary',
                        'Cuti' => 'primary',
                        'Sakit' => 'primary',
                        default => 'secondary',
                    })
                    ->sortable(),
                TextColumn::make('lokasiAbsensi.nama')
                    ->label('Lokasi Absensi')
                    ->default('Tidak Diketahui')
                    ->sortable(),
                TextColumn::make('catatan')
                    ->label('Catatan')
                    ->limit(50)
                    ->tooltip(fn (TextColumn $column): ?string => strlen($column->getState()) > 50 ? $column->getState() : null),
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
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if (!empty($data['name'])) {
                            $indicators['name'] = 'Nama: ' . $data['name'];
                        }
                        return $indicators;
                    }),
                SelectFilter::make('status_absensi')
                    ->label('Status Absensi')
                    ->options([
                        'Hadir' => 'Hadir',
                        'Terlambat' => 'Terlambat',
                        'Pulang Cepat' => 'Pulang Cepat',
                        'Tidak Hadir' => 'Tidak Hadir',
                        'Izin' => 'Izin',
                        'Cuti' => 'Cuti',
                        'Sakit' => 'Sakit',
                    ]),
                SelectFilter::make('lokasi_absensi_id')
                    ->label('Lokasi Absensi')
                    ->relationship('lokasiAbsensi', 'nama')
                    ->searchable()
                    ->preload(),
                Filter::make('tanggal_absensi')
                    ->form([
                        DatePicker::make('dari_tanggal')
                            ->label('Dari Tanggal'),
                        DatePicker::make('sampai_tanggal')
                            ->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['dari_tanggal'],
                                fn (Builder $query, $date): Builder => $query->whereDate('waktu_masuk', '>=', $date),
                            )
                            ->when(
                                $data['sampai_tanggal'],
                                fn (Builder $query, $date): Builder => $query->whereDate('waktu_masuk', '<=', $date),
                            );
                    })
                    ->label('Filter Tanggal Absensi'),
            ])
            ->actions([])
            ->bulkActions([])
            ->headerActions([
                Action::make('export_pdf')
                    ->label('Cetak PDF')
                    ->color('success')
                    ->icon('heroicon-o-document-arrow-down')
                    ->url(fn (Table $table): string => route('report.absensi-detail-pdf', [
                        'tableFilters' => [
                            'nama_karyawan' => [
                                'name' => request('tableFilters.nama_karyawan.name'),
                            ],
                            'status_absensi' => [
                                'value' => request('tableFilters.status_absensi.value'),
                            ],
                            'lokasi_absensi_id' => [
                                'value' => request('tableFilters.lokasi_absensi_id.value'),
                            ],
                            'tanggal_absensi' => [
                                'dari_tanggal' => request('tableFilters.tanggal_absensi.dari_tanggal'),
                                'sampai_tanggal' => request('tableFilters.tanggal_absensi.sampai_tanggal'),
                            ],
                        ],
                        'search' => request('search'),
                        'tableSortColumn' => request('tableSortColumn'),
                        'tableSortDirection' => request('tableSortDirection'),
                    ]))
                    ->openUrlInNewTab()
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
            'index' => Pages\ListLaporanAbsensis::route('/'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['karyawan.user', 'lokasiAbsensi'])
            ->orderBy('waktu_masuk', 'desc');
    }
}