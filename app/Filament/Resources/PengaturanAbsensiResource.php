<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PengaturanAbsensiResource\Pages;
use App\Filament\Resources\PengaturanAbsensiResource\RelationManagers;
use App\Models\PengaturanAbsensi;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;

class PengaturanAbsensiResource extends Resource
{
    protected static ?string $model = PengaturanAbsensi::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth'; // Ikon pengaturan
    protected static ?string $navigationGroup = 'Absensi'; // Kelompokkan di bawah grup Absensi
    protected static ?string $navigationLabel = 'Pengaturan Absensi';
    protected static ?string $pluralModelLabel = 'Pengaturan Absensi';
    protected static ?string $modelLabel = 'Pengaturan Absensi';
    protected static ?string $slug = 'pengaturan-absensi';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('kunci')
                    ->label('Kunci Pengaturan')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->helperText('Contoh: jam_masuk_standar, radius_default_meter. Tidak boleh ada spasi.'),
                TextInput::make('nilai')
                    ->label('Nilai Pengaturan')
                    ->required()
                    ->maxLength(65535)
                    ->helperText('Contoh: 08:00:00 atau 50 (untuk 50 meter)'),
                Textarea::make('deskripsi')
                    ->label('Deskripsi')
                    ->rows(3)
                    ->maxLength(65535)
                    ->nullable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kunci')
                    ->label('Kunci Pengaturan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nilai')
                    ->label('Nilai Pengaturan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('deskripsi')
                    ->label('Deskripsi')
                    ->limit(50)
                    ->tooltip(fn (PengaturanAbsensi $record): string => $record->deskripsi ?? '')
                    ->toggleable(isToggledHiddenByDefault: false),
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
            'index' => Pages\ListPengaturanAbsensis::route('/'),
            'create' => Pages\CreatePengaturanAbsensi::route('/create'),
            'edit' => Pages\EditPengaturanAbsensi::route('/{record}/edit'),
        ];
    }
}