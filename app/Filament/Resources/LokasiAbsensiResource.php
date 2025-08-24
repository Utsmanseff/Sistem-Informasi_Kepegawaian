<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\LokasiAbsensi;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Toggle; // Import Toggle
use App\Filament\Resources\LokasiAbsensiResource\Pages;
use Filament\Forms\Components\Textarea; // Import Textarea
use Filament\Forms\Components\TextInput; // Import TextInput
use App\Filament\Resources\LokasiAbsensiResource\RelationManagers;


class LokasiAbsensiResource extends Resource
{
    protected static ?string $model = LokasiAbsensi::class;

    protected static ?string $navigationIcon = 'heroicon-o-map-pin'; // Ikon pin lokasi
    protected static ?string $navigationGroup = 'Master Data';
    protected static ?string $navigationLabel = 'Lokasi Absensi';
    protected static ?string $pluralModelLabel = 'Lokasi Absensi';
    protected static ?string $modelLabel = 'Lokasi Absensi';
    protected static ?string $slug = 'lokasi-absensi';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Fieldset::make('Detail Lokasi')
                    ->schema([
                        TextInput::make('nama')
                            ->label('Nama Lokasi')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                    ])->columns(1), // Hanya satu kolom di fieldset ini

                Forms\Components\Fieldset::make('Koordinat & Radius')
                    ->schema([
                        TextInput::make('latitude')
                            ->label('Latitude')
                            ->required()
                            ->numeric()
                            ->placeholder('-6.200000'), // Contoh format
                        TextInput::make('longitude')
                            ->label('Longitude')
                            ->required()
                            ->numeric()
                            ->placeholder('106.816666'), // Contoh format
                        TextInput::make('radius_meter')
                            ->label('Radius Toleransi (meter)')
                            ->required()
                            ->numeric()
                            ->minValue(1) // Radius minimal 1 meter
                            ->maxValue(1000) // Batasi radius maksimal (misal 1km)
                            ->default(50), // Default radius 50 meter
                        Toggle::make('aktif')
                            ->label('Aktif')
                            ->helperText('Apakah lokasi ini aktif untuk absensi?')
                            ->default(true), // Default aktif
                    ])->columns(2), // Dua kolom di fieldset ini
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Lokasi')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('latitude')
                    ->label('Latitude')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('longitude')
                    ->label('Longitude')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('radius_meter')
                    ->label('Radius (m)')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('aktif')
                    ->label('Aktif')
                    ->boolean()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('aktif')
                    ->label('Status Aktif')
                    ->trueLabel('Aktif')
                    ->falseLabel('Tidak Aktif')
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

    public static function canViewAny(): bool
    {
        return Auth::user()->can('manage_lokasi_absensi');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLokasiAbsensis::route('/'),
            'create' => Pages\CreateLokasiAbsensi::route('/create'),
            'edit' => Pages\EditLokasiAbsensi::route('/{record}/edit'),
        ];
    }
}