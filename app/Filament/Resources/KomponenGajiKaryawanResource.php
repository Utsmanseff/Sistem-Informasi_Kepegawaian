<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Karyawan;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use App\Models\KomponenGajiKaryawan;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\KomponenGajiKaryawanResource\Pages;
use App\Filament\Resources\KomponenGajiKaryawanResource\RelationManagers;

class KomponenGajiKaryawanResource extends Resource
{
    protected static ?string $model = KomponenGajiKaryawan::class;

    protected static ?string $navigationIcon = 'heroicon-o-wallet'; 
    protected static ?string $navigationGroup = 'Penggajian'; 
    protected static ?string $navigationLabel = 'Komponen Gaji Karyawan';
    protected static ?string $pluralModelLabel = 'Komponen Gaji Karyawan';
    protected static ?string $modelLabel = 'Komponen Gaji Karyawan';
    protected static ?string $slug = 'komponen-gaji-karyawan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('karyawan_id')
                    ->label('Karyawan')
                    ->relationship('karyawan') 
                    ->getOptionLabelFromRecordUsing(fn (Karyawan $record) => $record->user->name) // Ambil nama dari user yang berelasi
                    ->searchable('user.name')
                    ->preload()
                    ->required()
                    ->placeholder('Pilih Karyawan'),
                Select::make('komponen_gaji_id')
                    ->label('Komponen Gaji')
                    ->relationship('komponenGaji', 'nama') // Ambil nama komponen dari relasi
                    ->required()
                    ->searchable()
                    ->preload()
                    ->placeholder('Pilih Komponen Gaji'),
                TextInput::make('jumlah')
                    ->label('Jumlah')
                    ->required()
                    ->numeric()
                    ->prefix('Rp') // Tambahkan prefix Rupiah
                    ->inputMode('decimal') // Memungkinkan input desimal
                    ->placeholder('Contoh: 5000000'),
                DatePicker::make('tanggal_efektif')
                    ->label('Tanggal Berlaku')
                    ->required()
                    ->default(now()), // Default tanggal hari ini
            ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('karyawan.user.name')
                    ->label('Nama Karyawan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('komponenGaji.nama')
                    ->label('Nama Komponen')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('jumlah')
                    ->label('Jumlah')
                    ->money('IDR') // Format sebagai mata uang Rupiah
                    ->sortable(),
                TextColumn::make('tanggal_efektif')
                    ->label('Berlaku Sejak')
                    ->date('d M Y')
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
                SelectFilter::make('karyawan_id') // Nama filter harus sesuai dengan foreign key
                    ->label('Nama Karyawan')
                    ->relationship('karyawan', 'user_id') 
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->user->name) 
                    ->searchable()
                    ->preload()
                    ->modifyQueryUsing(function (Builder $query, array $data): Builder {
                        if (isset($data['value'])) {
                            // Ini adalah filter utama berdasarkan karyawan_id
                            $query->where('karyawan_id', $data['value']);
                        }
                        return $query;
                    })
                    ->options(function (): array {
                        // Kita secara manual membuat opsi filter
                        return \App\Models\Karyawan::query()
                            ->join('users', 'karyawan.user_id', '=', 'users.id')
                            ->orderBy('users.name')
                            ->pluck('users.name', 'karyawan.id')
                            ->toArray();
                    }),
                SelectFilter::make('komponenGaji')
                    ->label('Komponen Gaji')
                    ->relationship('komponenGaji', 'nama')
                    ->searchable()
                    ->preload(),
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
            'index' => Pages\ListKomponenGajiKaryawans::route('/'),
            'create' => Pages\CreateKomponenGajiKaryawan::route('/create'),
            'edit' => Pages\EditKomponenGajiKaryawan::route('/{record}/edit'),
        ];
    }
}