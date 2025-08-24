<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\User;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\UserResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\UserResource\RelationManagers;
use Illuminate\Support\Facades\Hash; // Untuk hashing password

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    // Icon yang akan muncul di sidebar Filament
    protected static ?string $navigationIcon = 'heroicon-o-users';

    // Label navigasi (opsional, defaultnya "Users")
    protected static ?string $navigationLabel = 'Manajemen Pengguna';

    // Grup navigasi (opsional, jika ingin mengelompokkan menu)
    protected static ?string $navigationGroup = 'Pengaturan Sistem';

    // Prioritas navigasi (opsional, untuk urutan menu)
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true), // Validasi unique, kecuali saat mengedit record yang sama
                Forms\Components\TextInput::make('password')
                    ->password()
                    ->maxLength(255)
                    // Hashing password sebelum disimpan
                    ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                    // Hanya wajib saat membuat, tidak wajib saat mengedit (jika tidak diisi, password tidak diubah)
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->required(fn (string $operation): bool => $operation === 'create'),
                // Jika Anda punya relasi dengan karyawan, dan ingin memilih karyawan untuk user
                // Pastikan relasi 'karyawan' ada di model User
                // Forms\Components\Select::make('karyawan_id')
                //     ->relationship('karyawan', 'nama_lengkap') // Ganti 'nama_lengkap' dengan kolom nama di tabel karyawan
                //     ->nullable()
                //     ->placeholder('Pilih Karyawan (opsional)')
                //     ->searchable()
                //     ->preload(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                // Jika Anda punya relasi karyawan, tampilkan di tabel
                // Tables\Columns\TextColumn::make('karyawan.nama_lengkap')
                //     ->label('Karyawan Terkait')
                //     ->sortable()
                //     ->searchable(),
            ])
            ->filters([
                // Contoh filter
                // Tables\Filters\TrashedFilter::make(), // Jika menggunakan soft deletes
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
            // Jika ada relation manager, daftarkan di sini
            // contoh: RelationManagers\KaryawanRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return Auth::user()->can('manage_users');
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                // Jika Anda memiliki global scope yang tidak ingin diterapkan di admin panel, daftarkan di sini
                // SoftDeletingScope::class, // Jika Anda menggunakan soft deletes
            ]);
    }
}