<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\JabatanResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\JabatanResource\RelationManagers;
use App\Models\Jabatan; // Pastikan model Jabatan sudah diimpor

class JabatanResource extends Resource
{
    protected static ?string $model = Jabatan::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase'; // Ikon tas kerja
    protected static ?string $navigationGroup = 'Master Data'; 
    protected static ?string $navigationLabel = 'Jabatan';
    protected static ?string $pluralModelLabel = 'Jabatan';
    protected static ?string $modelLabel = 'Jabatan';
    protected static ?string $slug = 'jabatan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama')
                    ->label('Nama Jabatan')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                Forms\Components\Textarea::make('deskripsi')
                    ->label('Deskripsi Pekerjaan')
                    ->rows(3)
                    ->maxLength(65535)
                    ->nullable(),
                Forms\Components\TextInput::make('level_jenjang')
                    ->label('Level Jenjang')
                    ->maxLength(50)
                    ->nullable(),
                Forms\Components\TextInput::make('gaji_min')
                    ->label('Gaji Minimum')
                    ->numeric()
                    ->prefix('Rp')
                    ->minValue(0)
                    ->nullable(),
                Forms\Components\TextInput::make('gaji_max')
                    ->label('Gaji Maksimum')
                    ->numeric()
                    ->prefix('Rp')
                    ->minValue(0)
                    ->nullable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Jabatan')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('level_jenjang')
                    ->label('Level')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                Tables\Columns\TextColumn::make('gaji_min')
                    ->label('Gaji Min')
                    ->money('IDR') // Format sebagai mata uang Rupiah
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                Tables\Columns\TextColumn::make('gaji_max')
                    ->label('Gaji Max')
                    ->money('IDR') // Format sebagai mata uang Rupiah
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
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
            // Kita akan menambahkan relasi ke Karyawan di sini nanti jika diperlukan
        ];
    }

    public static function canViewAny(): bool
    {
        return Auth::user()->can('manage_jabatan');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListJabatans::route('/'),
            'create' => Pages\CreateJabatan::route('/create'),
            'edit' => Pages\EditJabatan::route('/{record}/edit'),
        ];
    }
}