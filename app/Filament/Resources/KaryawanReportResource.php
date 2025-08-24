<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Karyawan;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Barryvdh\DomPDF\Facade\Pdf; 
use Filament\Resources\Resource;
use Filament\Tables\Filters\Filter;
use Illuminate\Support\Facades\Auth;
use Filament\Tables\Columns\TextColumn;
use Filament\Notifications\Notification;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon; // Untuk format tanggal
use App\Models\Jabatan;    // Import model Jabatan
use App\Models\Departemen; // Import model Departemen
use App\Filament\Resources\KaryawanReportResource\Pages;

// Untuk PDF Export
use Filament\Forms\Components\TextInput; // Untuk filter nama
use Filament\Tables\Actions\Action; // Penting untuk header action

class KaryawanReportResource extends Resource
{
    protected static ?string $model = Karyawan::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text'; // Icon untuk laporan karyawan
    protected static ?string $navigationGroup = 'Laporan'; // Group navigasi "Laporan"
    protected static ?string $navigationLabel = 'Laporan Daftar Karyawan'; // Label di navigasi
    protected static ?int $navigationSort = 1; // Urutan di dalam group Laporan

    // Menonaktifkan fitur CRUD standar karena ini adalah Resource laporan
    public static function canCreate(): bool { return false; }
    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool { return false; }
    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool { return false; }
    public static function canDeleteAny(): bool { return false; }
    public static function canForceDelete(\Illuminate\Database\Eloquent\Model $record): bool { return false; }
    public static function canForceDeleteAny(): bool { return false; }
    public static function canReorder(): bool { return false; }
    public static function canView(\Illuminate\Database\Eloquent\Model $record): bool { return true; } // Boleh dilihat

    public static function form(Form $form): Form
    {
        // Form ini tidak akan digunakan karena kita menonaktifkan create/edit
        return $form->schema([]);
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
                TextColumn::make('departemen.nama') 
                    ->label('Departemen')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('jabatan.nama') 
                    ->label('Jabatan')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('jenis_kelamin')
                    ->label('J. Kelamin')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('nomor_telepon')
                    ->label('No. Telepon')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('tanggal_bergabung')
                    ->label('Tgl. Bergabung')
                    ->date('d M Y')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                 Filter::make('nama_karyawan') 
                    ->form([
                        TextInput::make('name') 
                            ->label('Nama Karyawan')
                            ->placeholder('Cari berdasarkan nama'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['name'], 
                                fn (Builder $query, $name): Builder => $query->whereHas('user', function ($q) use ($name) {
                                    $q->where('name', 'like', "%{$name}%");
                                })
                            );
                    }),
                SelectFilter::make('departemen_id')
                    ->label('Departemen')
                    ->options(Departemen::pluck('nama', 'id')->toArray()),
                SelectFilter::make('jabatan_id')
                    ->label('Jabatan')
                    ->options(Jabatan::pluck('nama', 'id')->toArray()),
                Tables\Filters\Filter::make('tanggal_bergabung')
                    ->form([
                        DatePicker::make('dari_tanggal')
                            ->label('Bergabung Dari'),
                        DatePicker::make('sampai_tanggal')
                            ->label('Bergabung Sampai'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['dari_tanggal'],
                                fn (Builder $query, $date): Builder => $query->whereDate('tanggal_bergabung', '>=', $date),
                            )
                            ->when(
                                $data['sampai_tanggal'],
                                fn (Builder $query, $date): Builder => $query->whereDate('tanggal_bergabung', '<=', $date),
                            );
                    })
                    ->label('Tanggal Bergabung'),
            ])
            ->actions([
                // Tidak ada row action untuk laporan
            ])
            ->bulkActions([
                // Tidak ada bulk action untuk laporan
            ])
            ->headerActions([
                Action::make('export_pdf')
                    ->label('Cetak PDF')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->url(function (Table $table): string {
                        $currentQueryParams = request()->query();

                        $cleanedParams = array_filter($currentQueryParams, function($key) {
                            return !str_starts_with($key, '_');
                        }, ARRAY_FILTER_USE_KEY);

                        return route('report.daftar-karyawan.pdf', $cleanedParams);
                    })
                    ->openUrlInNewTab(),
            ]);
    }

    // Metode untuk eager load relasi secara default
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['user', 'departemen', 'jabatan']);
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
            'index' => Pages\ListKaryawanReports::route('/'),
            // Hapus create/edit pages karena tidak diperlukan untuk laporan
            // 'create' => Pages\CreateKaryawanReport::route('/create'),
            // 'edit' => Pages\EditKaryawanReport::route('/{record}/edit'),
        ];
    }
}