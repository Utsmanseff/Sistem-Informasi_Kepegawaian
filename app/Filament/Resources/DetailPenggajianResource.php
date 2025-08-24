<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Karyawan;
use Filament\Forms\Form;
use App\Models\Penggajian;
use Filament\Tables\Table;
use App\Models\DetailPenggajian;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\DB;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\DetailPenggajianResource\Pages;
use App\Filament\Resources\DetailPenggajianResource\RelationManagers;
use Filament\Forms\Components\KeyValue; // Untuk menampilkan JSON rincian komponen

class DetailPenggajianResource extends Resource
{
    protected static ?string $model = DetailPenggajian::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text'; // Ikon dokumen
    protected static ?string $navigationGroup = 'Penggajian'; // Kelompokkan di bawah grup Penggajian
    protected static ?string $navigationLabel = 'Detail Penggajian';
    protected static ?string $pluralModelLabel = 'Detail Penggajian';
    protected static ?string $modelLabel = 'Detail Penggajian';
    protected static ?string $slug = 'detail-penggajian';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('penggajian_id')
                    ->label('Periode Penggajian')
                    ->relationship('penggajian')
                    ->getOptionLabelFromRecordUsing(fn (Penggajian $record) => $record->periode_mulai->format('d M Y') . ' - ' . $record->periode_akhir->format('d M Y'))
                    ->required()
                    ->searchable()
                    ->preload()
                    ->placeholder('Pilih Periode Penggajian'),
                Select::make('karyawan_id')
                    ->label('Karyawan')
                    ->relationship('karyawan') 
                    ->getOptionLabelFromRecordUsing(fn (Karyawan $record) => $record->user->name)
                    ->required()
                    ->searchable('user.name')
                    ->preload()
                    ->placeholder('Pilih Karyawan'),
                TextInput::make('gaji_pokok')
                    ->label('Gaji Pokok')
                    ->numeric()
                    ->prefix('Rp')
                    ->inputMode('decimal')
                    ->required(),
                TextInput::make('total_penambah')
                    ->label('Total Penambah')
                    ->numeric()
                    ->prefix('Rp')
                    ->inputMode('decimal')
                    ->required(),
                TextInput::make('total_pengurang')
                    ->label('Total Pengurang')
                    ->numeric()
                    ->prefix('Rp')
                    ->inputMode('decimal')
                    ->required(),
                TextInput::make('jumlah_lembur')
                    ->label('Jumlah Lembur')
                    ->numeric()
                    ->prefix('Rp')
                    ->inputMode('decimal')
                    ->nullable(),
                TextInput::make('gaji_bersih')
                    ->label('Gaji Bersih')
                    ->numeric()
                    ->prefix('Rp')
                    ->inputMode('decimal')
                    ->required()
                    ->readOnly(), // Gaji bersih biasanya dihitung, jadi hanya baca
                KeyValue::make('rincian_komponen_json')
                    ->label('Rincian Komponen Gaji')
                    ->keyLabel('Komponen')
                    ->valueLabel('Nilai')
                    ->addable(false) // Tidak bisa menambah di form ini (diisi otomatis oleh sistem)
                    ->deletable(false) // Tidak bisa menghapus
                    ->editableKeys(false) // Kunci tidak bisa diubah
                    ->editableValues(false) // Nilai tidak bisa diubah
                    ->default([])
                    ->columnSpanFull(),
                Forms\Components\DateTimePicker::make('slip_dibuat_pada')
                    ->label('Slip Dibuat Pada')
                    ->nullable()
                    ->seconds(false),
            ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('penggajian.periode_mulai') 
                    ->label('Periode Penggajian')
                    ->getStateUsing(fn ($record) =>
                        $record->penggajian->periode_mulai->format('d M Y') . ' - ' . $record->penggajian->periode_akhir->format('d M Y')
                    ),
                TextColumn::make('karyawan.user.name')
                    ->label('Nama Karyawan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('gaji_pokok')
                    ->label('Gaji Pokok')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('total_penambah')
                    ->label('Total Penambah')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('total_pengurang')
                    ->label('Total Pengurang')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('jumlah_lembur')
                    ->label('Jumlah Lembur')
                    ->money('IDR')
                    ->sortable()
                    ->placeholder('-'),
                TextColumn::make('gaji_bersih')
                    ->label('Gaji Bersih')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('slip_dibuat_pada')
                    ->label('Dibuat Pada')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label('Data Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('penggajian_id')
                    ->label('Filter Periode Penggajian')
                    ->options(function (): array {
                        return Penggajian::query()
                            ->orderBy('periode_mulai', 'desc')
                            ->get()
                            ->mapWithKeys(fn (Penggajian $penggajian) => [
                                $penggajian->id => $penggajian->periode_mulai->format('d M Y') . ' - ' . $penggajian->periode_akhir->format('d M Y')
                            ])
                            ->toArray();
                    })
                    ->getSearchResultsUsing(function (string $search) { 
                        return Penggajian::query()
                            ->where('periode_mulai', 'like', "%{$search}%")
                            ->orWhere('periode_akhir', 'like', "%{$search}%")
                            ->orderBy('periode_mulai', 'desc')
                            ->limit(50) // Batasi hasil pencarian
                            ->pluck(DB::raw("CONCAT(DATE_FORMAT(periode_mulai, '%d %M %Y'), ' - ', DATE_FORMAT(periode_akhir, '%d %M %Y'))"), 'id')
                            ->toArray();
                    })
                    ->preload(),
                SelectFilter::make('karyawan_id')
                    ->label('Filter Karyawan')
                    ->options(function (): array {
                        return Karyawan::query()
                            ->join('users', 'karyawan.user_id', '=', 'users.id')
                            ->orderBy('users.name')
                            ->pluck('users.name', 'karyawan.id') 
                            ->toArray();
                    })
                    ->getSearchResultsUsing(function (string $search) {
                        return Karyawan::query()
                            ->join('users', 'karyawan.user_id', '=', 'users.id') // Lakukan JOIN
                            ->where('users.name', 'like', "%{$search}%") 
                            ->orderBy('users.name')
                            ->limit(50) 
                            ->pluck('users.name', 'karyawan.id')
                            ->toArray();
                    })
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
            'index' => Pages\ListDetailPenggajians::route('/'),
            'create' => Pages\CreateDetailPenggajian::route('/create'),
            'edit' => Pages\EditDetailPenggajian::route('/{record}/edit'),
        ];
    }
}