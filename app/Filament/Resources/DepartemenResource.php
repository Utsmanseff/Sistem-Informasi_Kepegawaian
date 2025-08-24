<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use App\Models\Departemen;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\DepartemenResource\Pages;
use App\Filament\Resources\DepartemenResource\RelationManagers;

class DepartemenResource extends Resource
{
    protected static ?string $model = Departemen::class; // Model yang digunakan

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2'; // Ikon navigasi
    protected static ?string $navigationGroup = 'Master Data'; 
    protected static ?string $navigationLabel = 'Divisi'; // Label di sidebar
    protected static ?string $pluralModelLabel = 'Departemen'; // Label plural
    protected static ?string $modelLabel = 'Departemen'; // Label singular
    protected static ?string $slug = 'departemen'; // URL slug

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama')
                    ->label('Nama Departemen')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true), // Nama departemen harus unik
                Forms\Components\Textarea::make('deskripsi')
                    ->label('Deskripsi')
                    ->rows(3)
                    ->maxLength(65535),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Departemen')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('deskripsi')
                    ->label('Deskripsi')
                    ->limit(50) // Batasi tampilan deskripsi di tabel
                    ->tooltip(fn (Departemen $record): string => $record->deskripsi), // Tampilkan full deskripsi saat hover
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true), // Sembunyikan secara default
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui Pada')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true), // Sembunyikan secara default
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
            // Kita akan menambahkan relasi ke Karyawan di sini nanti
        ];
    }

    public static function canViewAny(): bool
    {
        return Auth::user()->can('manage_departemen');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDepartemens::route('/'),
            'create' => Pages\CreateDepartemen::route('/create'),
            'edit' => Pages\EditDepartemen::route('/{record}/edit'),
        ];
    }
}