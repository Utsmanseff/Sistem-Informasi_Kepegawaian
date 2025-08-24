<?php

namespace App\Filament\Resources;

use App\Enums\JenisKelaminEnum; // Pastikan Enum ini diimpor
use App\Filament\Resources\KaryawanResource\Pages;
use App\Filament\Resources\KaryawanResource\RelationManagers;
use App\Models\Karyawan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Select; // Import Select
use Filament\Forms\Components\DatePicker; // Import DatePicker
// use Filament\Tables\Columns\EnumColumn; // HAPUS BARIS INI
use Filament\Tables\Columns\TextColumn; // Pastikan ini ada
use Filament\Forms\Components\TextInput; // Import TextInput
use Filament\Forms\Components\Textarea;

class KaryawanResource extends Resource
{
    protected static ?string $model = Karyawan::class;

    protected static ?string $navigationIcon = 'heroicon-o-users'; // Ikon grup pengguna
    protected static ?string $navigationGroup = 'Master Data';
    protected static ?string $navigationLabel = 'Karyawan';
    protected static ?string $pluralModelLabel = 'Karyawan';
    protected static ?string $modelLabel = 'Karyawan';
    protected static ?string $slug = 'karyawan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Bagian 1: Informasi Dasar & Akun
                Forms\Components\Fieldset::make('Informasi Akun & Dasar')
                    ->schema([
                        Select::make('user_id')
                            ->label('Akun Pengguna (User)')
                            ->relationship('user', 'name') // 'user' adalah nama relasi di Model Karyawan, 'name' adalah field yang ditampilkan
                            ->required()
                            ->searchable()
                            ->preload()
                            ->placeholder('Pilih Akun Pengguna'),
                        TextInput::make('nip')
                            ->label('Nomor Induk Pegawai (NIP)')
                            ->required()
                            ->maxLength(50)
                            ->unique(ignoreRecord: true) // Pastikan NIP unik
                            ->columnSpanFull(),
                        TextInput::make('nomor_telepon')
                            ->label('Nomor Telepon')
                            ->tel()
                            ->maxLength(20)
                            ->nullable(),
                        DatePicker::make('tanggal_lahir')
                            ->label('Tanggal Lahir')
                            ->nullable()
                            ->maxDate(now()), // Tanggal lahir tidak bisa di masa depan
                        Select::make('jenis_kelamin')
                            ->label('Jenis Kelamin')
                            ->options(JenisKelaminEnum::class) // Menggunakan Enum untuk opsi
                            ->required(),
                        DatePicker::make('tanggal_bergabung')
                            ->label('Tanggal Bergabung')
                            ->required()
                            ->default(now()), // Default tanggal bergabung adalah hari ini
                    ])->columns(2),

                // Bagian 2: Informasi Organisasi
                Forms\Components\Fieldset::make('Informasi Organisasi')
                    ->schema([
                        Select::make('jabatan_id')
                            ->label('Jabatan')
                            ->relationship('jabatan', 'nama') // 'jabatan' adalah relasi, 'nama' adalah field yang ditampilkan
                            ->required()
                            ->searchable()
                            ->preload()
                            ->placeholder('Pilih Jabatan'),
                        Select::make('departemen_id')
                            ->label('Departemen')
                            ->relationship('departemen', 'nama') // 'departemen' adalah relasi, 'nama' adalah field yang ditampilkan
                            ->nullable()
                            ->searchable()
                            ->preload()
                            ->placeholder('Pilih Departemen'),// Membuat textarea menempati seluruh lebar kolom
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nip')
                    ->label('NIP')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Nama Karyawan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('jabatan.nama')
                    ->label('Jabatan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('departemen.nama')
                    ->label('Departemen')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                // UBAH BAGIAN INI
                TextColumn::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->badge() // Tambahkan ini!
                    ->sortable(),
                // AKHIR UBAH BAGIAN INI
                TextColumn::make('nomor_telepon')
                    ->label('Telepon')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('tanggal_bergabung')
                    ->label('Tgl. Bergabung')
                    ->date()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Diperbarui Pada')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('departemen')
                    ->label('Departemen')
                    ->relationship('departemen', 'nama'),
                Tables\Filters\SelectFilter::make('jabatan')
                    ->label('Jabatan')
                    ->relationship('jabatan', 'nama'),
                Tables\Filters\SelectFilter::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->options(JenisKelaminEnum::class), // Ini tetap sama untuk filter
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
            // Kita bisa menambahkan Relation Manager di sini nanti, misal untuk Komponen Gaji Karyawan
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKaryawans::route('/'),
            'create' => Pages\CreateKaryawan::route('/create'),
            'edit' => Pages\EditKaryawan::route('/{record}/edit'),
        ];
    }
}