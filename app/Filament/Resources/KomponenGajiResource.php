<?php

namespace App\Filament\Resources;

use App\Enums\TipeKomponenGajiEnum; // Pastikan Enum ini diimpor
use App\Filament\Resources\KomponenGajiResource\Pages;
use App\Filament\Resources\KomponenGajiResource\RelationManagers;
use App\Models\KomponenGaji;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\SelectFilter;

class KomponenGajiResource extends Resource
{
    protected static ?string $model = KomponenGaji::class;

    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar'; // Ikon mata uang
    protected static ?string $navigationGroup = 'Penggajian'; // Kelompokkan di bawah grup Penggajian
    protected static ?string $navigationLabel = 'Komponen Gaji';
    protected static ?string $pluralModelLabel = 'Komponen Gaji';
    protected static ?string $modelLabel = 'Komponen Gaji';
    protected static ?string $slug = 'komponen-gaji';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('nama')
                    ->label('Nama Komponen')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->helperText('Contoh: Gaji Pokok, Tunjangan Makan, Potongan BPJS.'),
                Select::make('tipe')
                    ->label('Tipe Komponen')
                    ->options(TipeKomponenGajiEnum::class) // Menggunakan Enum untuk opsi
                    ->required()
                    ->native(false), // Opsi native(false) agar tampilan dropdown lebih konsisten
                Toggle::make('is_tetap')
                    ->label('Nilai Tetap (Fixed)')
                    ->helperText('Apakah nilai komponen ini tetap atau bervariasi setiap periode?'),
                Toggle::make('is_kena_pajak')
                    ->label('Dikenakan Pajak')
                    ->helperText('Apakah komponen ini dikenakan perhitungan pajak PPh 21?'),
                Textarea::make('deskripsi')
                    ->label('Deskripsi')
                    ->rows(3)
                    ->maxLength(65535)
                    ->nullable()
                    ->columnSpanFull(),
            ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama')
                    ->label('Nama Komponen')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('tipe')
                    ->label('Tipe')
                    ->badge() // Menampilkan sebagai badge dengan warna dari Enum
                    ->sortable(),
                IconColumn::make('is_tetap')
                    ->label('Tetap')
                    ->boolean(),
                IconColumn::make('is_kena_pajak')
                    ->label('Kena Pajak')
                    ->boolean(),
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
                SelectFilter::make('tipe')
                    ->label('Tipe Komponen')
                    ->options(TipeKomponenGajiEnum::class),
                Tables\Filters\TernaryFilter::make('is_tetap')
                    ->label('Nilai Tetap')
                    ->trueLabel('Ya')
                    ->falseLabel('Tidak')
                    ->placeholder('Semua'),
                Tables\Filters\TernaryFilter::make('is_kena_pajak')
                    ->label('Kena Pajak')
                    ->trueLabel('Ya')
                    ->falseLabel('Tidak')
                    ->placeholder('Semua'),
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
            'index' => Pages\ListKomponenGajis::route('/'),
            'create' => Pages\CreateKomponenGaji::route('/create'),
            'edit' => Pages\EditKomponenGaji::route('/{record}/edit'),
        ];
    }
}