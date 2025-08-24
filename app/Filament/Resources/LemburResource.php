<?php

namespace App\Filament\Resources;

use Carbon\Carbon;
use Filament\Forms;
use Filament\Tables;
use App\Models\Lembur;
use App\Models\Karyawan;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TimePicker;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\LemburResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\LemburResource\RelationManagers;
use App\Enums\StatusLemburEnum; // Pastikan Enum ini diimpor

class LemburResource extends Resource
{
    protected static ?string $model = Lembur::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock'; // Ikon jam
    protected static ?string $navigationGroup = 'Absensi'; // Kelompokkan di bawah grup Absensi
    protected static ?string $navigationLabel = 'Lembur';
    protected static ?string $pluralModelLabel = 'Lembur';
    protected static ?string $modelLabel = 'Lembur';
    protected static ?string $slug = 'lembur';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Fieldset::make('Detail Pengajuan Lembur')
                    ->schema([
                       Select::make('karyawan_id')
                            ->label('Karyawan')
                            ->relationship('karyawan') // Ambil nama karyawan dari relasi User
                            ->getOptionLabelFromRecordUsing(fn (Karyawan $record) => $record->user->name)
                            ->required()
                            ->searchable('user.name')
                            ->preload()
                            ->placeholder('Pilih Karyawan'),
                        DatePicker::make('tanggal_lembur')
                            ->label('Tanggal Lembur')
                            ->required()
                            ->default(now()),
                        TimePicker::make('waktu_mulai')
                            ->label('Waktu Mulai')
                            ->required()
                            ->seconds(false),
                        TimePicker::make('waktu_selesai')
                            ->label('Waktu Selesai')
                            ->required()
                            ->seconds(false)
                            ->after('waktu_mulai'), // Waktu selesai harus setelah waktu mulai
                        TextInput::make('total_jam')
                            ->label('Total Jam Lembur')
                            ->numeric()
                            ->minValue(0.01)
                            ->step(0.01) // Memungkinkan desimal (misal: 2.5 jam)
                            ->required()
                            ->readOnly() // Biasanya dihitung otomatis
                            ->helperText('Total jam lembur akan dihitung otomatis.'),
                        Textarea::make('deskripsi_pekerjaan')
                            ->label('Deskripsi Pekerjaan')
                            ->rows(3)
                            ->maxLength(65535)
                            ->required()
                            ->columnSpanFull(),
                        Select::make('status') // Menggunakan 'status' sesuai migrasi Anda
                            ->label('Status Pengajuan')
                            ->options(StatusLemburEnum::class) // Menggunakan Enum
                            ->default(StatusLemburEnum::diajukan->value) // Default status Diajukan
                            ->required()
                            ->native(false)
                            ->columnSpanFull(),
                        Fieldset::make('Persetujuan (Hanya untuk Admin/Atasan)')
                            ->schema([
                                Select::make('disetujui_oleh_user_id')
                                    ->label('Disetujui Oleh')
                                    ->relationship('disetujuiOleh', 'name') // Relasi ke User
                                    ->nullable()
                                    ->searchable()
                                    ->preload()
                                    ->placeholder('Pilih User yang Menyetujui'),
                                Forms\Components\DateTimePicker::make('tanggal_persetujuan')
                                    ->label('Tanggal Persetujuan')
                                    ->nullable()
                                    ->seconds(false),
                                TextInput::make('jumlah_bayar') // Tambahan kolom jumlah_bayar
                                    ->label('Jumlah Bayar')
                                    ->prefix('IDR') // Menambahkan prefix IDR
                                    ->numeric() // Memastikan input hanya angka
                                    ->inputMode('decimal') // Mengatur mode input untuk desimal
                                    ->nullable(),
                                Textarea::make('catatan_persetujuan')
                                    ->label('Catatan Persetujuan/Penolakan')
                                    ->rows(2)
                                    ->maxLength(65535)
                                    ->nullable()
                                    ->columnSpanFull(),
                            ])->columns(2),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            // ->query(
            //     Lembur::query()->where('status', '=', StatusLemburEnum::diajukan)
            // )
            ->columns([
                TextColumn::make('karyawan.user.name')
                    ->label('Karyawan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('tanggal_lembur')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('waktu_mulai')
                    ->label('Mulai')
                    ->time('H:i')
                    ->sortable(),
                TextColumn::make('waktu_selesai')
                    ->label('Selesai')
                    ->time('H:i')
                    ->sortable(),
                TextColumn::make('total_jam')
                    ->label('Total Jam')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('status') // Menggunakan 'status' sesuai migrasi Anda
                    ->label('Status')
                    ->badge() // Menampilkan sebagai badge dengan warna dari Enum
                    ->sortable(),
                TextColumn::make('disetujuiOleh.name')
                    ->label('Disetujui Oleh')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('jumlah_bayar') // Tambahan kolom jumlah_bayar
                    ->label('Jumlah Bayar')
                    ->money('IDR') // Format sebagai mata uang Rupiah
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->default('Belum dihitung'),
                TextColumn::make('created_at')
                    ->label('Diajukan Pada')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // SelectFilter::make('karyawan')
                //     ->label('Karyawan')
                //     ->relationship('karyawan', 'user.name')
                //     ->searchable()
                //     ->preload(),
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(StatusLemburEnum::class),
                Tables\Filters\Filter::make('tanggal_lembur')
                    ->form([
                        DatePicker::make('dari_tanggal'),
                        DatePicker::make('sampai_tanggal'),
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
                    })
                    ->label('Rentang Tanggal Lembur'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Detail') // Ubah label menjadi "Detail"
                    ->color('info')
                    ->modalHeading(fn (Lembur $record) => 'Detail Permohonan Lembur: ' . $record->karyawan->user->name),

                // Action "Terima"
                Tables\Actions\Action::make('terima_lembur')
                    ->label('Terima')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Lembur $record): bool => $record->status === StatusLemburEnum::diajukan)
                    ->modalSubmitActionLabel('Ya, Terima Permohonan Ini')
                    ->modalCancelActionLabel('Batal')
                    ->modalHeading('Konfirmasi Penerimaan Lembur')
                    ->modalDescription('Apakah Anda yakin ingin MENERIMA permohonan lembur ini? Jumlah bayar akan dihitung secara otomatis.')
                    ->form([
                        // Pastikan ini adalah input Catatan Persetujuan, BUKAN untuk input jumlah bayar
                        Forms\Components\Textarea::make('catatan_persetujuan')
                            ->label('Catatan Persetujuan (Opsional)')
                            ->rows(3)
                            ->maxLength(65535),
                    ])
                    ->action(function (Lembur $record, array $data) {
                        // Periksa kembali status untuk menghindari double processing
                        if ($record->status !== StatusLemburEnum::diajukan) {
                            Notification::make()
                                ->title('Gagal Memproses')
                                ->body('Permohonan lembur ini sudah tidak dalam status "Diajukan".')
                                ->danger()
                                ->send();
                            return;
                        }

                        // --- LOGIKA PERHITUNGAN JUMLAH BAYAR DIPINDAH KESINI ---
                        $tarifPerJam = 20000;
                        // Ambil total_jam yang sudah tersimpan di record
                        $totalHours = $record->total_jam;

                        // Konversi total_jam ke menit untuk perhitungan yang lebih akurat
                        $totalMinutes = $totalHours * 60;
                        $jumlahBayar = round($totalMinutes * ($tarifPerJam / 60), 0);
                        // --- AKHIR LOGIKA PERHITUNGAN ---

                        // Update status permohonan lembur beserta jumlah_bayar
                        $record->update([
                            'status' => StatusLemburEnum::disetujui,
                            'disetujui_oleh_user_id' => Auth::id(),
                            'tanggal_persetujuan' => Carbon::now(),
                            'catatan_persetujuan' => $data['catatan_persetujuan'],
                            'jumlah_bayar' => $jumlahBayar, // Simpan jumlah_bayar yang baru dihitung
                        ]);

                        Notification::make()
                            ->title('Permohonan Lembur Diterima')
                            ->body('Permohonan lembur karyawan ' . $record->karyawan->user->name . ' pada tanggal ' . $record->tanggal_lembur->format('d M Y') . ' berhasil diterima dengan jumlah bayar Rp' . number_format($jumlahBayar, 0, ',', '.') . '.')
                            ->success()
                            ->send();
                    }),


                // Action "Tolak"
                Tables\Actions\Action::make('tolak_lembur') // Nama action unik
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (Lembur $record): bool => $record->status === StatusLemburEnum::diajukan)
                    ->modalSubmitActionLabel('Ya, Tolak Permohonan Ini')
                    ->modalCancelActionLabel('Batal')
                    ->modalHeading('Konfirmasi Penolakan Lembur')
                    ->modalDescription('Apakah Anda yakin ingin MENOLAK permohonan lembur ini?')
                    ->form([
                        Forms\Components\Textarea::make('catatan_persetujuan')
                            ->label('Catatan Penolakan (Wajib)')
                            ->rows(3)
                            ->required() // Catatan wajib saat menolak
                            ->maxLength(65535),
                    ])
                    ->action(function (Lembur $record, array $data) {
                        // Periksa kembali status untuk menghindari double processing
                        if ($record->status !== StatusLemburEnum::diajukan) {
                            Notification::make()
                                ->title('Gagal Memproses')
                                ->body('Permohonan lembur ini sudah tidak dalam status "Diajukan".')
                                ->danger()
                                ->send();
                            return;
                        }

                        // Update status permohonan lembur
                        $record->update([
                            'status' => StatusLemburEnum::ditolak,
                            'disetujui_oleh_user_id' => Auth::id(),
                            'tanggal_persetujuan' => Carbon::now(),
                            'catatan_persetujuan' => $data['catatan_persetujuan'],
                        ]);

                        Notification::make()
                            ->title('Permohonan Lembur Ditolak')
                            ->body('Permohonan lembur karyawan ' . $record->karyawan->user->name . ' pada tanggal ' . $record->tanggal_lembur->format('d M Y') . ' berhasil ditolak.')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListLemburs::route('/'),
            'create' => Pages\CreateLembur::route('/create'),
            'edit' => Pages\EditLembur::route('/{record}/edit'),
        ];
    }
}