<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Karyawan;
use Filament\Forms\Form;
use App\Models\JenisCuti;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use App\Models\AlokasiCutiKaryawan;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\AlokasiCutiKaryawanResource\Pages;
use App\Filament\Resources\AlokasiCutiKaryawanResource\RelationManagers;

class AlokasiCutiKaryawanResource extends Resource
{
    protected static ?string $model = AlokasiCutiKaryawan::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days'; // Ikon kalender hari
    protected static ?string $navigationGroup = 'Cuti & Izin'; // Kelompokkan di bawah grup Cuti & Izin
    protected static ?string $navigationLabel = 'Alokasi Cuti Karyawan';
    protected static ?string $pluralModelLabel = 'Alokasi Cuti Karyawan';
    protected static ?string $modelLabel = 'Alokasi Cuti Karyawan';
    protected static ?string $slug = 'alokasi-cuti-karyawan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('karyawan_id')
                    ->label('Karyawan')
                    ->relationship('karyawan') // Ambil nama karyawan dari relasi user
                    ->getOptionLabelFromRecordUsing(fn (Karyawan $record) => $record->user->name)
                    ->required()
                    ->searchable('user.name')
                    ->preload()
                    ->placeholder('Pilih Karyawan'),

                Select::make('jenis_cuti_id')
                    ->label('Jenis Cuti')
                    ->relationship('jenisCuti', 'nama') // <-- Sesuaikan dengan nama kolom yang benar (asumsi 'nama_cuti')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->placeholder('Pilih Jenis Cuti'),

                TextInput::make('tahun_berlaku')
                    ->label('Tahun Berlaku')
                    ->required()
                    ->numeric()
                    ->minValue(2000)
                    ->maxValue(2100)
                    ->default(date('Y')), // Default tahun saat ini

                TextInput::make('jumlah_hari')
                    ->label('Jumlah Hari Alokasi')
                    ->numeric()
                    ->minValue(0)
                    ->required()
                    ->default(0), // Default 0, sesuai permintaan Anda

                TextInput::make('hari_terpakai')
                    ->label('Hari Terpakai')
                    ->numeric()
                    ->minValue(0)
                    ->default(0)
                    ->readOnly() // Biasanya di-update oleh sistem saat cuti disetujui
                    ->helperText('Jumlah hari cuti yang sudah terpakai (biasanya dihitung otomatis).'),
            ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('karyawan.user.name')
                    ->label('Karyawan')
                    ->searchable(query: fn (Builder $query, string $search) => $query->whereHas('karyawan.user', function (Builder $subQuery) use ($search) {
                        $subQuery->where('name', 'like', "%{$search}%");
                    })) // <-- Perbaikan di sini
                    ->sortable(query: fn (Builder $query, string $direction) => $query->orderBy(
                        Karyawan::select('name') // Menggunakan nama dari tabel 'users' via relasi 'karyawan.user'
                            ->join('users', 'karyawan.user_id', '=', 'users.id')
                            ->whereColumn('karyawan.id', 'alokasi_cuti_karyawan.karyawan_id'),
                        $direction
                    )), // <-- Perbaikan di sini

                TextColumn::make('jenisCuti.nama')
                    ->label('Jenis Cuti')
                    ->searchable(query: fn (Builder $query, string $search) => $query->whereHas('jenisCuti', function (Builder $subQuery) use ($search) {
                        $subQuery->where('nama', 'like', "%{$search}%");
                    })) // <-- Perbaikan di sini
                    ->sortable(query: fn (Builder $query, string $direction) => $query->orderBy(
                        JenisCuti::select('nama')
                            ->whereColumn('jenis_cuti.id', 'alokasi_cuti_karyawan.jenis_cuti_id'),
                        $direction
                    )), // <-- Perbaikan di sini

                TextColumn::make('tahun_berlaku')
                    ->label('Tahun')
                    ->sortable(),

                TextColumn::make('jumlah_hari')
                    ->label('Alokasi')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('hari_terpakai')
                    ->label('Terpakai')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('sisa_hari')
                    ->label('Sisa Cuti')
                    ->getStateUsing(fn (AlokasiCutiKaryawan $record): int => $record->jumlah_hari - $record->hari_terpakai)
                    ->color(fn (AlokasiCutiKaryawan $record): string => ($record->jumlah_hari - $record->hari_terpakai) <= 0 ? 'danger' : 'success')
                    ->sortable(query: fn (Builder $query, string $direction) => $query->orderByRaw('(jumlah_hari - hari_terpakai) ' . $direction)),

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
                // SelectFilter::make('karyawan')
                //     ->label('Filter Karyawan')
                //     ->relationship('karyawan', 'user.name')
                //     ->searchable()
                //     ->preload(),
                // SelectFilter::make('jenisCuti')
                //     ->label('Filter Jenis Cuti')
                //     ->relationship('jenisCuti', 'nama')
                //     ->searchable()
                //     ->preload(),
                // Tables\Filters\Filter::make('tahun_berlaku')
                //     ->form([
                //         TextInput::make('tahun')
                //             ->label('Tahun Alokasi')
                //             ->numeric(),
                //     ])
                //     ->query(function (Builder $query, array $data): Builder {
                //         return $query
                //             ->when(
                //                 $data['tahun'],
                //                 fn (Builder $query, $tahun): Builder => $query->where('tahun_berlaku', $tahun),
                //             );
                //     }),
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
            'index' => Pages\ListAlokasiCutiKaryawans::route('/'),
            'create' => Pages\CreateAlokasiCutiKaryawan::route('/create'),
            'edit' => Pages\EditAlokasiCutiKaryawan::route('/{record}/edit'),
        ];
    }
}