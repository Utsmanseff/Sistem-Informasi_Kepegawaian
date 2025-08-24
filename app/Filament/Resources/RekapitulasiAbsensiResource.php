<?php

namespace App\Filament\Resources;

use Carbon\Carbon;
use Filament\Forms;
use Filament\Tables;
use App\Models\User; 
use Filament\Forms\Form;
use App\Models\Karyawan; 
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Resources\Pages\Page;
use Filament\Tables\Actions\Action;
use Filament\Tables\Filters\Filter;
use Illuminate\Support\Facades\DB; 
use App\Models\RekapitulasiAbsensi; 
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\QueryBuilder;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Actions\HeaderActionsPosition;
use App\Filament\Resources\RekapitulasiAbsensiResource\Pages;
use Filament\Tables\Filters\QueryBuilder\Constraints\DateConstraint;
use Filament\Tables\Filters\QueryBuilder\Constraints\TextConstraint;
use Filament\Tables\Filters\QueryBuilder\Constraints\SelectConstraint;

class RekapitulasiAbsensiResource extends Resource
{
    protected static ?string $model = RekapitulasiAbsensi::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'Laporan';
    protected static ?string $navigationLabel = 'Rekapitulasi Absensi';
    protected static ?string $pluralModelLabel = 'Rekapitulasi Absensi';

    protected static ?string $recordTitleAttribute = 'karyawan_nama';

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('karyawan_nama')
                    ->label('Nama Karyawan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('karyawan_nip')
                    ->label('NIP')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('tahun')
                    ->label('Tahun')
                    ->sortable(),
                TextColumn::make('bulan')
                    ->label('Bulan')
                    ->formatStateUsing(function ($state): string {
                        // Handle null atau invalid values
                        if (is_null($state) || !is_numeric($state)) {
                            return '-';
                        }
                        
                        $bulan = (int) $state;
                        
                        // Validasi range bulan (1-12)
                        if ($bulan < 1 || $bulan > 12) {
                            return '-';
                        }
                        
                        // Array nama bulan dalam bahasa Indonesia
                        $namaBulan = [
                            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                        ];
                        
                        return $namaBulan[$bulan];
                    })
                    ->sortable(),
                TextColumn::make('total_hadir')
                    ->label('Hadir')
                    ->summarize(Tables\Columns\Summarizers\Sum::make())
                    ->alignCenter(),
                TextColumn::make('total_terlambat')
                    ->label('Terlambat')
                    ->summarize(Tables\Columns\Summarizers\Sum::make())
                    ->alignCenter(),
                TextColumn::make('total_pulang_cepat')
                    ->label('Pulang Cepat')
                    ->summarize(Tables\Columns\Summarizers\Sum::make())
                    ->alignCenter(),
                TextColumn::make('total_tidak_hadir')
                    ->label('Tidak Hadir')
                    ->summarize(Tables\Columns\Summarizers\Sum::make())
                    ->alignCenter(),
                TextColumn::make('total_cuti')
                    ->label('Cuti')
                    ->summarize(Tables\Columns\Summarizers\Sum::make())
                    ->alignCenter(),
                TextColumn::make('total_izin')
                    ->label('Izin')
                    ->summarize(Tables\Columns\Summarizers\Sum::make())
                    ->alignCenter(),
                TextColumn::make('total_sakit')
                    ->label('Sakit')
                    ->summarize(Tables\Columns\Summarizers\Sum::make())
                    ->alignCenter(),
                TextColumn::make('total_hari_kerja')
                    ->label('Total Hari Kerja')
                    ->summarize(Tables\Columns\Summarizers\Sum::make())
                    ->alignCenter(),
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
                    
                SelectFilter::make('tahun')
                    ->label('Tahun')
                    ->options(function () {
                        return RekapitulasiAbsensi::whereNotNull('tahun')
                            ->distinct('tahun')
                            ->pluck('tahun', 'tahun')
                            ->sortDesc()
                            ->toArray();
                    }),
                    
                SelectFilter::make('bulan')
                    ->label('Bulan')
                    ->options(function () {
                        $months = [];
                        for ($i = 1; $i <= 12; $i++) {
                            $months[$i] = [
                                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                            ][$i];
                        }
                        return $months;
                    })
            ])
            ->headerActions([
                Action::make('export_pdf')
                    ->label('Export PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('success')
                    ->url(fn (): string => route('report.rekapitulasi-absensi.pdf', [
                        'nama_karyawan' => request('tableFilters.nama_karyawan.name'),
                        'tahun' => request('tableFilters.tahun.value'),
                        'bulan' => request('tableFilters.bulan.value'),
                    ]))
                    ->openUrlInNewTab()
                    ->button()
                    ->outlined(),
            ])
            ->actions([
                // Tidak ada aksi untuk laporan rekapitulasi
            ])
            ->bulkActions([
                // Tidak ada bulk actions
            ])
            ->defaultSort('karyawan_nama', 'asc')
            ->striped()
            ->paginated([10, 25, 50, 100])
            // Tambahkan filter untuk menghilangkan data dengan bulan NULL
            ->modifyQueryUsing(function (Builder $query) {
                return $query->whereNotNull('bulan')->whereNotNull('tahun');
            });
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
            'index' => Pages\ListRekapitulasiAbsensis::route('/'),
        ];
    }

    // Method helper untuk mendapatkan data yang sudah difilter
    public static function getFilteredData($filters = [])
    {
        $query = RekapitulasiAbsensi::query()
            ->whereNotNull('bulan')
            ->whereNotNull('tahun');

        // Apply filter karyawan
        if (!empty($filters['karyawan_id'])) {
            $query->where('karyawan_id', $filters['karyawan_id']);
        }

        // Apply filter tahun
        if (!empty($filters['tahun'])) {
            $query->where('tahun', $filters['tahun']);
        }

        // Apply filter bulan
        if (!empty($filters['bulan'])) {
            $query->where('bulan', $filters['bulan']);
        }

        return $query->orderBy('karyawan_nama', 'asc')
                    ->orderBy('tahun', 'desc')
                    ->orderBy('bulan', 'desc')
                    ->get();
    }

    // Method helper untuk mendapatkan informasi filter yang diterapkan
    public static function getFilterInfo($filters = [])
    {
        $info = [];

        if (!empty($filters['karyawan_id'])) {
            $karyawan = Karyawan::with('user')->find($filters['karyawan_id']);
            if ($karyawan) {
                $info['karyawan'] = $karyawan->user->name . ' (' . $karyawan->nip . ')';
            }
        } else {
            $info['karyawan'] = 'Semua Karyawan';
        }
        
        if (!empty($filters['tahun'])) {
            $info['tahun'] = $filters['tahun'];
        } else {
            $info['tahun'] = 'Semua Tahun';
        }

        if (!empty($filters['bulan'])) {
            $namaBulan = [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
            ];
            $info['bulan'] = $namaBulan[$filters['bulan']] ?? '';
            $info['bulan_angka'] = $filters['bulan'];
        } else {
            $info['bulan'] = 'Semua Bulan';
            $info['bulan_angka'] = '';
        }

        return $info;
    }
}