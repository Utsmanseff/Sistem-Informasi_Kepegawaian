<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Absensi;
use App\Models\Karyawan;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\AbsensiResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\AbsensiResource\RelationManagers;
use Filament\Tables\Columns\BadgeColumn; // Untuk status absensi
use App\Enums\StatusAbsensiEnum; // Kita akan buat enum ini nanti
use Filament\Forms\Components\DateTimePicker; // Untuk waktu masuk/keluar
use Filament\Tables\Columns\IconColumn; // Untuk menampilkan ikon jika diperlukan

class AbsensiResource extends Resource
{
    protected static ?string $model = Absensi::class;

    protected static ?string $navigationIcon = 'heroicon-o-finger-print'; // Ikon sidik jari
    protected static ?string $navigationGroup = 'Absensi'; // Kelompokkan dalam navigasi
    protected static ?string $navigationLabel = 'Data Absensi';
    protected static ?string $pluralModelLabel = 'Data Absensi';
    protected static ?string $modelLabel = 'Absensi';
    protected static ?string $slug = 'absensi';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Fieldset::make('Detail Absensi')
                    ->schema([
                        Select::make('karyawan_id')
                            ->label('Karyawan')
                            ->relationship('karyawan') // Ambil nama karyawan dari relasi User
                            ->getOptionLabelFromRecordUsing(fn (Karyawan $record) => $record->user->name)
                            ->required()
                            ->searchable('user.name')
                            ->preload()
                            ->placeholder('Pilih Karyawan'),
                        Select::make('lokasi_absensi_id')
                            ->label('Lokasi Absensi')
                            ->relationship('lokasiAbsensi', 'nama') 
                            ->nullable()
                            ->searchable()
                            ->preload()
                            ->placeholder('Pilih Lokasi Absensi'),
                        DateTimePicker::make('waktu_masuk')
                            ->label('Waktu Masuk')
                            ->seconds(false) // Tidak perlu detik
                            ->nullable(),
                        TextInput::make('lat_masuk')
                            ->label('Lat. Masuk')
                            ->numeric()
                            ->step(0.00000001) // Akurasi 8 desimal
                            ->nullable(),
                        TextInput::make('long_masuk')
                            ->label('Long. Masuk')
                            ->numeric()
                            ->step(0.00000001) // Akurasi 8 desimal
                            ->nullable(),
                        DateTimePicker::make('waktu_keluar')
                            ->label('Waktu Keluar')
                            ->seconds(false)
                            ->nullable(),
                        TextInput::make('lat_keluar')
                            ->label('Lat. Keluar')
                            ->numeric()
                            ->step(0.00000001)
                            ->nullable(),
                        TextInput::make('long_keluar')
                            ->label('Long. Keluar')
                            ->numeric()
                            ->step(0.00000001)
                            ->nullable(),
                        Select::make('status_absensi')
                            ->label('Status Absensi')
                            ->options(StatusAbsensiEnum::class) // Menggunakan Enum
                            ->nullable(),
                        Textarea::make('catatan')
                            ->label('Catatan')
                            ->rows(2)
                            ->maxLength(65535)
                            ->nullable()
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('karyawan.user.name')
                    ->label('Nama Karyawan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('waktu_masuk')
                    ->label('Waktu Masuk')
                    ->dateTime('d M Y H:i') // Format tanggal dan waktu
                    ->sortable(),
                TextColumn::make('waktu_keluar')
                    ->label('Waktu Keluar')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->placeholder('Belum Keluar'), // Teks jika waktu keluar null
                TextColumn::make('lokasiAbsensi.nama')
                    ->label('Lokasi Absensi')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('status_absensi')
                    ->label('Status')
                    ->badge() // Akan menampilkan badge jika Enumnya mengimplementasikan HasColor
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status_absensi')
                    ->label('Status Absensi')
                    ->options(StatusAbsensiEnum::class), // Filter berdasarkan Enum
                Tables\Filters\Filter::make('tanggal_absensi')
                    ->form([
                        Forms\Components\DatePicker::make('dari_tanggal'),
                        Forms\Components\DatePicker::make('sampai_tanggal'),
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
                    ->label('Rentang Tanggal'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListAbsensis::route('/'),
            'create' => Pages\CreateAbsensi::route('/create'),
            'edit' => Pages\EditAbsensi::route('/{record}/edit'),
        ];
    }
}