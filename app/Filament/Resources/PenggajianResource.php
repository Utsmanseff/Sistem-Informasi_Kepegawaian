<?php

namespace App\Filament\Resources;

use Carbon\Carbon;
use Filament\Forms;
use Filament\Tables;
use App\Models\Lembur;
use App\Models\Absensi; 
use App\Models\Karyawan;
use Filament\Forms\Form;
use App\Models\Penggajian;
use Filament\Tables\Table;
use App\Models\KomponenGaji; 
use App\Enums\StatusLemburEnum; 
use App\Models\DetailPenggajian;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\DB;
use App\Enums\StatusPenggajianEnum;
use Filament\Tables\Actions\Action;
use Illuminate\Support\Facades\Log;
use App\Enums\TipeKomponenGajiEnum; 
use App\Models\KomponenGajiKaryawan;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Forms\Components\DatePicker;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\PenggajianResource\Pages;
use App\Filament\Resources\PenggajianResource\RelationManagers;

class PenggajianResource extends Resource
{
    protected static ?string $model = Penggajian::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar'; // Ikon kalender
    protected static ?string $navigationGroup = 'Penggajian'; // Kelompokkan di bawah grup Penggajian
    protected static ?string $navigationLabel = 'Periode Penggajian';
    protected static ?string $pluralModelLabel = 'Periode Penggajian';
    protected static ?string $modelLabel = 'Periode Penggajian';
    protected static ?string $slug = 'periode-penggajian';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                DatePicker::make('periode_mulai')
                    ->label('Periode Mulai')
                    ->required(),
                DatePicker::make('periode_akhir')
                    ->label('Periode Akhir')
                    ->required(),
                DatePicker::make('tanggal_bayar')
                    ->label('Tanggal Pembayaran')
                    ->nullable(), 
                Select::make('status')
                    ->label('Status Penggajian')
                    ->options([
                        'draft' => 'Draft',
                        'diproses' => 'Diproses',
                        'dibayar' => 'Dibayar',
                        'dibatalkan' => 'Dibatalkan',
                    ])
                    ->default('draft') 
                    ->required(),
                TextInput::make('total_kotor')
                    ->label('Total Gaji Kotor')
                    ->numeric()
                    ->prefix('Rp')
                    ->nullable(), 
                TextInput::make('total_potongan')
                    ->label('Total Potongan')
                    ->numeric()
                    ->prefix('Rp')
                    ->nullable(), 
                TextInput::make('total_bersih')
                    ->label('Total Gaji Bersih')
                    ->numeric()
                    ->prefix('Rp')
                    ->nullable(), 
                Select::make('diproses_oleh_user_id')
                    ->label('Diproses Oleh')
                    ->relationship('diprosesOleh', 'name') 
                    ->searchable()
                    ->preload()
                    ->nullable(), 
            ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('periode')
                    ->label('Periode Penggajian')
                    ->getStateUsing(fn ($record) => $record->periode_mulai->format('M Y') . ' - ' . $record->periode_akhir->format('M Y')) // Menggabungkan tanggal
                    ->searchable(['periode_mulai', 'periode_akhir']) // Memungkinkan pencarian berdasarkan rentang tanggal
                    ->sortable(['periode_mulai', 'periode_akhir']),
                TextColumn::make('tanggal_bayar')
                    ->label('Tanggal Dibayar')
                    ->date('d M Y')
                    ->placeholder('Belum Dibayar') // Tampilkan ini jika NULL
                    ->sortable(),
                BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'secondary' => 'draft',
                        'warning' => 'diproses',
                        'success' => 'dibayar',
                        'danger' => 'dibatalkan',
                    ])
                    ->sortable(),
                TextColumn::make('total_kotor')
                    ->label('Total Kotor')
                    ->money('IDR') // Format sebagai mata uang Rupiah
                    ->sortable()
                    ->default('-'),
                TextColumn::make('total_potongan')
                    ->label('Total Potongan')
                    ->money('IDR') // Format sebagai mata uang Rupiah
                    ->sortable()
                    ->default('-'),
                TextColumn::make('total_bersih')
                    ->label('Total Bersih')
                    ->money('IDR') // Format sebagai mata uang Rupiah
                    ->sortable()
                    ->default('-'),
                TextColumn::make('diprosesOleh.name') 
                    ->label('Diproses Oleh')
                    ->placeholder('N/A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->headerActions([
                // Aksi baru untuk proses penggajian massal
                Action::make('proses_penggajian_massal')
                    ->label('Proses Penggajian Massal')
                    ->icon('heroicon-o-calculator')
                    ->color('primary')
                    ->modalSubmitActionLabel('Proses Sekarang')
                    ->modalCancelActionLabel('Batal')
                    ->modalHeading('Proses Penggajian Massal')
                    ->modalDescription('Pilih periode penggajian untuk memproses gaji semua karyawan.')
                    ->form([
                        Forms\Components\DatePicker::make('periode_mulai')
                            ->label('Periode Mulai')
                            ->required()
                            ->default(Carbon::now()->startOfMonth()->format('Y-m-d')),
                        Forms\Components\DatePicker::make('periode_akhir')
                            ->label('Periode Akhir')
                            ->required()
                            ->default(Carbon::now()->endOfMonth()->format('Y-m-d'))
                            ->afterOrEqual('periode_mulai'),
                        Forms\Components\DatePicker::make('tanggal_bayar')
                            ->label('Tanggal Bayar')
                            ->required()
                            ->default(now()),
                    ])
                    ->action(function (array $data) {
                        DB::beginTransaction();
                        try {
                            $periodeMulai = Carbon::parse($data['periode_mulai']);
                            $periodeAkhir = Carbon::parse($data['periode_akhir']);
                            $tanggalBayar = Carbon::parse($data['tanggal_bayar']);

                            // Cek apakah periode penggajian sudah ada yang statusnya bukan 'Dibatalkan'
                            $existingPenggajian = Penggajian::where('periode_mulai', $periodeMulai)
                                                            ->where('periode_akhir', $periodeAkhir)
                                                            ->whereNotIn('status', [StatusPenggajianEnum::Dibatalkan])
                                                            ->first();

                            if ($existingPenggajian) {
                                Notification::make()
                                    ->title('Gagal Memproses')
                                    ->body('Penggajian untuk periode ini sudah ada (Status: ' . $existingPenggajian->status->getLabel() . '). Silakan edit record yang sudah ada jika perlu.')
                                    ->danger()
                                    ->send();
                                DB::rollBack();
                                return;
                            }

                            // Buat record Penggajian baru dengan status Draft
                            $penggajian = Penggajian::create([
                                'periode_mulai' => $periodeMulai,
                                'periode_akhir' => $periodeAkhir,
                                'tanggal_bayar' => $tanggalBayar,
                                'status' => StatusPenggajianEnum::Diproses, // Langsung diproses sesuai skenario
                                'diproses_oleh_user_id' => Auth::id(),
                                'total_kotor' => 0, // Akan diakumulasikan
                                'total_potongan' => 0, // Akan diakumulasikan
                                'total_bersih' => 0, // Akan diakumulasikan
                            ]);

                            // Ambil semua karyawan yang relevan
                            $allKaryawan = Karyawan::all();

                            // Optimasi: Ambil semua komponen gaji yang relevan, absensi, dan lembur terlebih dahulu
                            $komponenGajiPokokId = KomponenGaji::where('nama', 'Gaji Pokok')->first()?->id;
                            $komponenPenambahIds = KomponenGaji::where('tipe', TipeKomponenGajiEnum::Penambah)
                                                                 ->where('nama', '!=', 'Gaji Pokok')
                                                                 ->pluck('id')->toArray();
                            $komponenPengurangIds = KomponenGaji::where('tipe', TipeKomponenGajiEnum::Pengurang)
                                                                  ->pluck('id')->toArray();

                            // Ambil data komponen gaji karyawan yang efektif pada atau sebelum akhir periode
                            // Kelompokkan berdasarkan karyawan_id
                            $komponenKaryawanData = KomponenGajiKaryawan::whereIn('karyawan_id', $allKaryawan->pluck('id'))
                                ->whereDate('tanggal_efektif', '<=', $periodeAkhir)
                                ->get()
                                ->groupBy('karyawan_id')
                                ->map(function ($items) {
                                    return $items->sortByDesc('tanggal_efektif')->unique('komponen_gaji_id');
                                });

                            // Ambil data lembur yang disetujui dalam periode
                            $lemburData = Lembur::whereIn('karyawan_id', $allKaryawan->pluck('id'))
                                ->whereBetween('tanggal_lembur', [$periodeMulai, $periodeAkhir])
                                ->get()
                                ->groupBy('karyawan_id');

                            // Ambil data absensi 'Izin' dalam periode
                            $izinData = Absensi::whereIn('karyawan_id', $allKaryawan->pluck('id'))
                                ->where('status_absensi', 'Izin')
                                ->whereBetween('waktu_masuk', [$periodeMulai->startOfDay(), $periodeAkhir->endOfDay()])
                                ->get()
                                ->groupBy('karyawan_id');

                            // Hitung jumlah hari dalam periode gaji untuk perhitungan potongan per hari
                            $jumlahHariDalamPeriode = $periodeMulai->diffInDays($periodeAkhir) + 1; // Atau $periodeMulai->diffInDays($periodeAkhir) + 1; tergantung definisi "perhari"

                            $totalGajiKotorGlobal = 0;
                            $totalPotonganGlobal = 0;
                            $totalGajiBersihGlobal = 0;
                            $processedEmployeesCount = 0;

                            // Loop setiap karyawan untuk menghitung gaji
                            foreach ($allKaryawan as $karyawan) {
                                Log::info('Processing payroll for employee: ' . $karyawan->user->name . ' (ID: ' . $karyawan->id . ')');

                                $gajiPokok = 0;
                                $totalPenambahKaryawan = 0;
                                $totalPengurangKaryawan = 0;
                                $jumlahLemburDibayar = 0;
                                $rincianKomponen = [];

                                // --- 1. Ambil Gaji Pokok ---
                                $karyawanKomponen = $komponenKaryawanData->get($karyawan->id);
                                if ($karyawanKomponen) {
                                    $gajiPokokKomponen = $karyawanKomponen->firstWhere('komponen_gaji_id', $komponenGajiPokokId);
                                    if ($gajiPokokKomponen) {
                                        $gajiPokok = $gajiPokokKomponen->jumlah;
                                        $rincianKomponen['Gaji Pokok'] = $gajiPokok;
                                    }
                                }
                                Log::info("  Gaji Pokok: " . $gajiPokok);

                                // --- 2. Hitung Total Penambah (selain Gaji Pokok) ---
                                if ($karyawanKomponen && !empty($komponenPenambahIds)) {
                                    foreach ($komponenPenambahIds as $komponenId) {
                                        $penambah = $karyawanKomponen->firstWhere('komponen_gaji_id', $komponenId);
                                        if ($penambah) {
                                            $totalPenambahKaryawan += $penambah->jumlah;
                                            $komponenNama = KomponenGaji::find($komponenId)?->nama;
                                            if ($komponenNama) {
                                                $rincianKomponen[$komponenNama] = $penambah->jumlah;
                                            }
                                        }
                                    }
                                }

                                // --- 3. Hitung Total Pengurang (dari Komponen Gaji Karyawan) ---
                                if ($karyawanKomponen && !empty($komponenPengurangIds)) {
                                    foreach ($komponenPengurangIds as $komponenId) {
                                        $pengurang = $karyawanKomponen->firstWhere('komponen_gaji_id', $komponenId);
                                        if ($pengurang) {
                                            $totalPengurangKaryawan += $pengurang->jumlah;
                                            $komponenNama = KomponenGaji::find($komponenId)?->nama;
                                            if ($komponenNama) {
                                                $rincianKomponen[$komponenNama] = $pengurang->jumlah;
                                            }
                                        }
                                    }
                                }

                                // --- 4. Hitung Jumlah Lembur ---
                                $lemburKaryawan = $lemburData->get($karyawan->id);
                                if ($lemburKaryawan) {
                                    $jumlahLemburDibayar = $lemburKaryawan->sum('jumlah_bayar');
                                    if ($jumlahLemburDibayar > 0) {
                                        $rincianKomponen['Lembur'] = $jumlahLemburDibayar;
                                    }
                                }
                                Log::info("  Jumlah Lembur Dibayar: " . $jumlahLemburDibayar);

                                // --- 5. Hitung Potongan Absensi (Izin) ---
                                $izinKaryawan = $izinData->get($karyawan->id);
                                $jumlahHariIzin = $izinKaryawan ? $izinKaryawan->count() : 0;
                                $potonganIzin = 0;
                                Log::info("  Jumlah Hari Izin: " . $jumlahHariIzin);

                                if ($jumlahHariIzin > 0 && $gajiPokok > 0 && $jumlahHariDalamPeriode > 0) {
                                    $potonganPerHari = $gajiPokok / $jumlahHariDalamPeriode;
                                    $potonganIzin = $jumlahHariIzin * $potonganPerHari;
                                    $rincianKomponen['Potongan Izin (' . $jumlahHariIzin . ' hari)'] = round($potonganIzin, 2); // Round untuk presisi
                                }
                                $totalPengurangKaryawan += $potonganIzin;
                                Log::info("  Potongan Izin: " . $potonganIzin);
                                Log::info("  Total Pengurang (termasuk Izin): " . $totalPengurangKaryawan);

                                // --- 6. Hitung Gaji Bersih ---
                                $gajiBersih = $gajiPokok + $totalPenambahKaryawan + $jumlahLemburDibayar - $totalPengurangKaryawan;

                                // Buat record DetailPenggajian
                                DetailPenggajian::create([
                                    'penggajian_id' => $penggajian->id,
                                    'karyawan_id' => $karyawan->id,
                                    'gaji_pokok' => $gajiPokok,
                                    'total_penambah' => $totalPenambahKaryawan,
                                    'total_pengurang' => $totalPengurangKaryawan,
                                    'jumlah_lembur' => $jumlahLemburDibayar,
                                    'gaji_bersih' => $gajiBersih,
                                    'rincian_komponen_json' => $rincianKomponen,
                                    'slip_dibuat_pada' => Carbon::now(),
                                ]);

                                // Akumulasi total untuk record Penggajian utama
                                $totalGajiKotorGlobal += ($gajiPokok + $totalPenambahKaryawan + $jumlahLemburDibayar); // Total gaji kotor adalah gaji pokok + semua penambah (termasuk lembur)
                                $totalPotonganGlobal += $totalPengurangKaryawan;
                                $totalGajiBersihGlobal += $gajiBersih;
                                $processedEmployeesCount++;
                                Log::info("  Final Rincian Komponen: " . json_encode($rincianKomponen));
                                Log::info("  Gaji Bersih: " . $gajiBersih);
                                Log::info("--------------------------------------------------");
                            }

                            // Update total di record Penggajian utama
                            $penggajian->update([
                                'status' => StatusPenggajianEnum::Dibayar, // Ubah status menjadi Dibayar
                                'total_kotor' => $totalGajiKotorGlobal,
                                'total_potongan' => $totalPotonganGlobal,
                                'total_bersih' => $totalGajiBersihGlobal,
                            ]);

                            DB::commit();

                            Notification::make()
                                ->title('Penggajian Massal Berhasil!')
                                ->body('Penggajian untuk ' . $processedEmployeesCount . ' karyawan pada periode ' . $periodeMulai->format('d M Y') . ' - ' . $periodeAkhir->format('d M Y') . ' berhasil diproses dan dibayar.')
                                ->success()
                                ->send();

                        } catch (\Exception $e) {
                            DB::rollBack();
                            Notification::make()
                                ->title('Gagal Memproses Penggajian Massal')
                                ->body('Terjadi kesalahan: ' . $e->getMessage())
                                ->danger()
                                ->send();
                            // Log error untuk debugging lebih lanjut
                            Log::error('Error processing bulk payroll: ' . $e->getMessage() . ' on line ' . $e->getLine() . ' in ' . $e->getFile());
                        }
                    }),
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
            'index' => Pages\ListPenggajians::route('/'),
            'create' => Pages\CreatePenggajian::route('/create'),
            'edit' => Pages\EditPenggajian::route('/{record}/edit'),
        ];
    }
}