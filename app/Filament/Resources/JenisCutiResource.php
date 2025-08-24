<?php

namespace App\Filament\Resources;

use App\Filament\Resources\JenisCutiResource\Pages;
use App\Filament\Resources\JenisCutiResource\RelationManagers;
use App\Models\JenisCuti;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;

class JenisCutiResource extends Resource
{
    protected static ?string $model = JenisCuti::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase'; // Ikon tas kerja (untuk cuti)
    protected static ?string $navigationGroup = 'Cuti & Izin'; // Kelompokkan di bawah grup Cuti & Izin
    protected static ?string $navigationLabel = 'Jenis Cuti';
    protected static ?string $pluralModelLabel = 'Jenis Cuti';
    protected static ?string $modelLabel = 'Jenis Cuti';
    protected static ?string $slug = 'jenis-cuti';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('nama')
                    ->label('Nama Jenis Cuti')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->helperText('Contoh: Cuti Tahunan, Cuti Sakit, Cuti Melahirkan.'),
                TextInput::make('maksimal_hari')
                    ->label('Maksimal Hari')
                    ->numeric()
                    ->minValue(0) // Minimal 0 hari
                    ->default(0) // Default 0 hari jika tidak diisi
                    ->required()
                    ->helperText('Jumlah hari cuti yang dialokasikan secara default untuk jenis cuti ini.'),
                Toggle::make('is_berbayar')
                    ->label('Berbayar?')
                    ->helperText('Apakah cuti ini dibayar? (Contoh: Cuti Tahunan)'),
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
                    ->label('Nama Jenis Cuti')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('maksimal_hari')
                    ->label('Maksimal Hari')
                    ->numeric()
                    ->sortable()
                    ->default('-'),
                IconColumn::make('is_berbayar')
                    ->label('Berbayar?')
                    ->boolean(),
                TextColumn::make('deskripsi')
                    ->label('Deskripsi')
                    ->numeric()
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
                Tables\Filters\TernaryFilter::make('is_berbayar')
                    ->label('Berbayar?')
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
            'index' => Pages\ListJenisCutis::route('/'),
            'create' => Pages\CreateJenisCuti::route('/create'),
            'edit' => Pages\EditJenisCuti::route('/{record}/edit'),
        ];
    }
}