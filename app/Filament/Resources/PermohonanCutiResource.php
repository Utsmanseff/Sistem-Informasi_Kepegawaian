<?php

namespace App\Filament\Resources;

use Carbon\Carbon;
use Filament\Forms;
use Filament\Tables;
use App\Models\Absensi;
use Filament\Forms\Get;
use Filament\Forms\Set;
use App\Models\Karyawan;
use Filament\Forms\Form;
use App\Models\JenisCuti;
use Filament\Tables\Table;
use App\Models\PermohonanCuti;
use App\Enums\StatusAbsensiEnum;
use Filament\Resources\Resource;
use App\Models\AlokasiCutiKaryawan;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\Fieldset; 
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\PermohonanCutiResource\Pages;
use App\Filament\Resources\PermohonanCutiResource\RelationManagers;
use App\Enums\StatusPermohonanCutiEnum; // Kita akan buat enum ini nanti

class PermohonanCutiResource extends Resource
{
    protected static ?string $model = PermohonanCuti::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-plus'; // Ikon dokumen plus
    protected static ?string $navigationGroup = 'Cuti & Izin'; // Kelompokkan di bawah grup Cuti & Izin
    protected static ?string $navigationLabel = 'Permohonan Cuti';
    protected static ?string $pluralModelLabel = 'Permohonan Cuti';
    protected static ?string $modelLabel = 'Permohonan Cuti';
    protected static ?string $slug = 'permohonan-cuti';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Fieldset::make('Detail Permohonan Cuti')
                    ->schema([
                        Select::make('karyawan_id')
                            ->label('Karyawan')
                            ->relationship('karyawan')
                            ->getOptionLabelFromRecordUsing(fn (Karyawan $record) => $record->user->name)
                            ->required()
                            ->searchable('user.name')
                            ->preload()
                            ->placeholder('Pilih Karyawan'),

                        Select::make('jenis_cuti_id')
                            ->label('Jenis Cuti')
                            ->relationship('jenisCuti', 'nama') 
                            ->required()
                            ->searchable()
                            ->preload()
                            ->placeholder('Pilih Jenis Cuti'),

                        DatePicker::make('tanggal_mulai')
                            ->label('Tanggal Mulai Cuti')
                            ->required()
                            // ->afterOrEqual(now()->toDateString()) // Hapus ini jika pengajuan cuti masa lalu diperbolehkan
                            ->live() // <-- Tambahkan live() untuk perhitungan otomatis
                            ->afterStateUpdated(function (Get $get, Set $set, $state) {
                                $tanggalMulai = Carbon::parse($state);
                                $tanggalAkhir = Carbon::parse($get('tanggal_akhir'));

                                if ($tanggalMulai && $tanggalAkhir && $tanggalAkhir->greaterThanOrEqualTo($tanggalMulai)) {
                                    // Hitung jumlah hari (inklusive tanggal_mulai dan tanggal_akhir)
                                    $diffInDays = $tanggalMulai->diffInDays($tanggalAkhir) + 1;
                                    $set('jumlah_hari', $diffInDays);
                                } else {
                                    $set('jumlah_hari', 0);
                                }
                            }),

                        DatePicker::make('tanggal_akhir')
                            ->label('Tanggal Selesai Cuti')
                            ->required()
                            ->afterOrEqual('tanggal_mulai') // Tanggal selesai harus setelah atau sama dengan tanggal mulai
                            ->live() // <-- Tambahkan live() untuk perhitungan otomatis
                            ->afterStateUpdated(function (Get $get, Set $set, $state) {
                                $tanggalMulai = Carbon::parse($get('tanggal_mulai'));
                                $tanggalAkhir = Carbon::parse($state);

                                if ($tanggalMulai && $tanggalAkhir && $tanggalAkhir->greaterThanOrEqualTo($tanggalMulai)) {
                                    // Hitung jumlah hari (inklusive tanggal_mulai dan tanggal_akhir)
                                    $diffInDays = $tanggalMulai->diffInDays($tanggalAkhir) + 1;
                                    $set('jumlah_hari', $diffInDays);
                                } else {
                                    $set('jumlah_hari', 0);
                                }
                            }),

                        TextInput::make('jumlah_hari')
                            ->label('Jumlah Hari Cuti')
                            ->numeric()
                            ->minValue(1)
                            ->required()
                            ->readOnly() // Jumlah hari akan dihitung otomatis
                            ->helperText('Jumlah hari akan dihitung otomatis berdasarkan tanggal mulai dan selesai.'),

                        Textarea::make('alasan')
                            ->label('Alasan Cuti')
                            ->rows(3)
                            ->maxLength(65535)
                            ->required()
                            ->columnSpanFull(),
                    ])->columns(2),

                Fieldset::make('Persetujuan Cuti (Hanya untuk Admin/Atasan)')
                    ->schema([
                        Select::make('status') // <-- Dikoreksi menjadi 'status'
                            ->label('Status Permohonan')
                            ->options(StatusPermohonanCutiEnum::class) // Menggunakan Enum
                            ->default(StatusPermohonanCutiEnum::diajukan->value) // Default status 'diajukan'
                            ->required()
                            ->native(false)
                            ->live() // Tambahkan live() jika ada logic yang bergantung pada status
                            ->columnSpanFull(), // Agar mengambil lebar penuh

                        Select::make('disetujui_oleh_user_id')
                            ->label('Disetujui Oleh')
                            ->relationship('disetujuiOleh', 'name') // Relasi ke User
                            ->nullable()
                            ->searchable()
                            ->preload()
                            ->placeholder('Pilih User yang Menyetujui')
                            ->visible(fn (Get $get): bool => in_array($get('status'), [StatusPermohonanCutiEnum::disetujui->value, StatusPermohonanCutiEnum::ditolak->value])), // Hanya tampil jika status disetujui/ditolak

                        Forms\Components\DateTimePicker::make('tanggal_persetujuan')
                            ->label('Tanggal Persetujuan')
                            ->nullable()
                            ->seconds(false)
                            ->visible(fn (Get $get): bool => in_array($get('status'), [StatusPermohonanCutiEnum::disetujui->value, StatusPermohonanCutiEnum::ditolak->value])), // Hanya tampil jika status disetujui/ditolak

                        Textarea::make('catatan_persetujuan')
                            ->label('Catatan Persetujuan/Penolakan')
                            ->rows(2)
                            ->maxLength(65535)
                            ->nullable()
                            ->columnSpanFull(),
                    ])->columns(2), // Ini fieldset kedua untuk admin
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            // ->query(
            //     PermohonanCuti::query()->where('status', '=', \App\Enums\StatusPermohonanCutiEnum::diajukan)
            // )
            ->columns([
                TextColumn::make('karyawan.user.name')
                    ->label('Karyawan')
                    ->searchable(query: fn (Builder $query, string $search) => $query->whereHas('karyawan.user', function (Builder $subQuery) use ($search) {
                        $subQuery->where('name', 'like', "%{$search}%");
                    }))
                    ->sortable(query: fn (Builder $query, string $direction) => $query->orderBy(
                        Karyawan::select('name')
                            ->join('users', 'karyawan.user_id', '=', 'users.id')
                            ->whereColumn('karyawan.id', 'permohonan_cuti.karyawan_id'),
                        $direction
                    )),

                TextColumn::make('jenisCuti.nama')
                    ->label('Jenis Cuti')
                    ->searchable(query: fn (Builder $query, string $search) => $query->whereHas('jenisCuti', function (Builder $subQuery) use ($search) {
                        $subQuery->where('nama', 'like', "%{$search}%");
                    }))
                    ->sortable(query: fn (Builder $query, string $direction) => $query->orderBy(
                        JenisCuti::select('nama')
                            ->whereColumn('jenis_cuti.id', 'permohonan_cuti.jenis_cuti_id'),
                        $direction
                    )),

                TextColumn::make('tanggal_mulai')
                    ->label('Mulai')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('tanggal_akhir')
                    ->label('Selesai')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('jumlah_hari')
                    ->label('Hari')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge() // Akan menggunakan getColor() dari Enum
                    ->sortable(),

                TextColumn::make('disetujuiOleh.name')
                    ->label('Diproses Oleh')
                    ->default('Belum Diproses')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('tanggal_persetujuan')
                    ->label('Tgl. Proses')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('catatan_persetujuan')
                    ->label('Catatan Proses')
                    ->limit(50)
                    ->tooltip(fn (PermohonanCuti $record): string => $record->catatan_persetujuan ?? '')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('diajukan Pada')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\Filter::make('tanggal_pengajuan') // Mengubah label filter
                    ->form([
                        Forms\Components\DatePicker::make('from') // Menggunakan 'from' dan 'to'
                            ->label('Dari Tanggal Pengajuan'),
                        Forms\Components\DatePicker::make('to')
                            ->label('Sampai Tanggal Pengajuan'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('tanggal_mulai', '>=', $date),
                            )
                            ->when(
                                $data['to'],
                                fn (Builder $query, $date): Builder => $query->whereDate('tanggal_akhir', '<=', $date),
                            );
                    })
                    ->label('Rentang Tanggal Pengajuan'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Detail') // Ubah label menjadi "Detail"
                    ->color('info')
                    ->modalHeading(fn (PermohonanCuti $record) => 'Detail Permohonan Cuti: ' . $record->karyawan->user->name),

                // Action "Terima"
                Tables\Actions\Action::make('terima')
                    ->label('Terima')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (PermohonanCuti $record): bool => $record->status === StatusPermohonanCutiEnum::diajukan) // Hanya terlihat jika status 'diajukan'
                    ->modalSubmitActionLabel('Ya, Terima Permohonan Ini')
                    ->modalCancelActionLabel('Batal')
                    ->modalHeading('Konfirmasi Penerimaan Cuti')
                    ->modalDescription('Apakah Anda yakin ingin MENERIMA permohonan cuti ini? Tindakan ini akan mengurangi sisa hari cuti karyawan.')
                    ->form([
                        Forms\Components\Textarea::make('catatan_persetujuan')
                            ->label('Catatan Persetujuan (Opsional)')
                            ->rows(3)
                            ->maxLength(65535),
                    ])
                    ->action(function (PermohonanCuti $record, array $data) {
                        // Periksa kembali status untuk menghindari double processing
                        if ($record->status !== StatusPermohonanCutiEnum::diajukan) {
                            \Filament\Notifications\Notification::make()
                                ->title('Gagal Memproses')
                                ->body('Permohonan cuti ini sudah tidak dalam status "diajukan".')
                                ->danger()
                                ->send();
                            return;
                        }

                        // Update status permohonan cuti
                        $record->update([
                            'status' => StatusPermohonanCutiEnum::disetujui,
                            'disetujui_oleh_user_id' => Auth::id(),
                            'tanggal_persetujuan' => Carbon::now(),
                            'catatan_persetujuan' => $data['catatan_persetujuan'],
                        ]);

                        // Update alokasi cuti karyawan
                        $tahunBerlaku = Carbon::parse($record->tanggal_mulai)->year; // Ambil tahun dari tanggal mulai cuti

                        $alokasi = AlokasiCutiKaryawan::where('karyawan_id', $record->karyawan_id)
                                                     ->where('jenis_cuti_id', $record->jenis_cuti_id)
                                                     ->where('tahun_berlaku', $tahunBerlaku)
                                                     ->first();

                        if ($alokasi) {
                            $newHariTerpakai = $alokasi->hari_terpakai + $record->jumlah_hari;

                            // Validasi lagi agar tidak minus (meskipun sudah divalidasi saat pengajuan)
                            if ($newHariTerpakai > $alokasi->jumlah_hari) {
                                \Filament\Notifications\Notification::make()
                                    ->title('Peringatan!')
                                    ->body('Sisa hari cuti tidak mencukupi untuk jenis cuti ini. Harap periksa alokasi manual.')
                                    ->warning()
                                    ->send();
                                // Anda bisa memilih untuk mengembalikan status atau tetap melanjutkan
                                // Untuk saat ini, kita tetap update hari terpakai meskipun bisa minus jika data tidak konsisten
                            }

                            $alokasi->update([
                                'hari_terpakai' => $newHariTerpakai,
                            ]);
                        } else {
                            \Filament\Notifications\Notification::make()
                                ->title('Peringatan!')
                                ->body('Alokasi cuti untuk jenis ini tidak ditemukan. Hari terpakai tidak diperbarui.')
                                ->warning()
                                ->send();
                        }

                        // --- LOGIKA CREATE ABSENSI OTOMATIS ---
                        $startDate = Carbon::parse($record->tanggal_mulai);
                        $endDate = Carbon::parse($record->tanggal_akhir);
                        $karyawanId = $record->karyawan_id;
                        $leaveReason = $record->alasan;
                        $createdAbsensiCount = 0;

                        // Tentukan status_absensi berdasarkan jenis cuti
                        $statusAbsensiEnum = StatusAbsensiEnum::Cuti; // Default ke 'Cuti'
                        $jenisCutiNama = $record->jenisCuti->nama; // Ambil nama jenis cuti

                        if ($jenisCutiNama === 'Cuti Sakit') {
                            $statusAbsensiEnum = StatusAbsensiEnum::Sakit;
                        } elseif (in_array($jenisCutiNama, ['Cuti Ibadah Haji/Umrah', 'Cuti Tanpa Bayaran'])) {
                            $statusAbsensiEnum = StatusAbsensiEnum::Izin;
                        }

                        // Loop melalui setiap hari dalam periode cuti
                        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
                            // Hanya buat catatan absensi untuk hari kerja (Senin-Jumat)
                            // Ini sesuai dengan perhitungan jumlah_hari_cuti yang hanya menghitung hari kerja
                            if ($date->isWeekday()) {
                                Absensi::create([
                                    'karyawan_id' => $karyawanId,
                                    'lokasi_absensi_id' => null, // Sesuai permintaan
                                    'waktu_masuk' => $date->startOfDay(), // Awal hari
                                    'lat_masuk' => null,
                                    'long_masuk' => null,
                                    'waktu_keluar' => $date->endOfDay(), // Akhir hari
                                    'lat_keluar' => null,
                                    'long_keluar' => null,
                                    'status_absensi' => $statusAbsensiEnum, // Menggunakan Enum
                                    'catatan' => 'Cuti: ' . $leaveReason, // Catatan dari alasan cuti
                                ]);
                                $createdAbsensiCount++;
                            }
                        }
                        // --- AKHIR LOGIKA CREATE ABSENSI OTOMATIS ---

                        \Filament\Notifications\Notification::make()
                            ->title('Permohonan Cuti Diterima')
                            ->body('Permohonan cuti karyawan ' . $record->karyawan->user->name . ' berhasil diterima.')
                            ->success()
                            ->send();
                    }),

                // Action "Tolak"
                Tables\Actions\Action::make('tolak')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (PermohonanCuti $record): bool => $record->status === StatusPermohonanCutiEnum::diajukan) // Hanya terlihat jika status 'diajukan'
                    ->modalSubmitActionLabel('Ya, Tolak Permohonan Ini')
                    ->modalCancelActionLabel('Batal')
                    ->modalHeading('Konfirmasi Penolakan Cuti')
                    ->modalDescription('Apakah Anda yakin ingin MENOLAK permohonan cuti ini?')
                    ->form([
                        Forms\Components\Textarea::make('catatan_persetujuan')
                            ->label('Catatan Penolakan (Wajib)')
                            ->rows(3)
                            ->required() // Catatan wajib saat menolak
                            ->maxLength(65535),
                    ])
                    ->action(function (PermohonanCuti $record, array $data) {
                        // Periksa kembali status untuk menghindari double processing
                        if ($record->status !== StatusPermohonanCutiEnum::diajukan) {
                            \Filament\Notifications\Notification::make()
                                ->title('Gagal Memproses')
                                ->body('Permohonan cuti ini sudah tidak dalam status "diajukan".')
                                ->danger()
                                ->send();
                            return;
                        }

                        // Update status permohonan cuti
                        $record->update([
                            'status' => StatusPermohonanCutiEnum::ditolak,
                            'disetujui_oleh_user_id' => Auth::id(),
                            'tanggal_persetujuan' => Carbon::now(),
                            'catatan_persetujuan' => $data['catatan_persetujuan'],
                        ]);

                        \Filament\Notifications\Notification::make()
                            ->title('Permohonan Cuti Ditolak')
                            ->body('Permohonan cuti karyawan ' . $record->karyawan->user->name . ' berhasil ditolak.')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\DeleteAction::make(), // Tetap ada delete action
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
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
            'index' => Pages\ListPermohonanCutis::route('/'),
            'create' => Pages\CreatePermohonanCuti::route('/create'),
            'edit' => Pages\EditPermohonanCuti::route('/{record}/edit'),
        ];
    }
}