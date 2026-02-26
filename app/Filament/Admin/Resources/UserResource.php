<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    // Sesuaikan ikon dengan desainmu (orang/team)
    protected static ?string $navigationIcon = 'heroicon-o-users';
    
    // 1. Ubah Nama Menu jadi "Team" (Sesuai Desain)
    protected static ?string $navigationLabel = 'Team';
    protected static ?string $pluralModelLabel = 'Team Members';
    protected static ?int $navigationSort = 4; // Taruh di bawah Banner

    // 2. Filter: Hanya Tampilkan Staff (Admin/Stock/Owner), Buyer JANGAN.
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('role', '!=', 'buyer'); // Buyer kita usir dari menu ini
    }

    // 3. Security: Hanya Owner yang boleh masuk sini
    public static function canViewAny(): bool
    {
        $user = Auth::user();

        return $user && $user->role === 'owner';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Upload Foto (Sesuai Desain Add Team Member)
                Forms\Components\FileUpload::make('avatar_url')
                    ->label('Photo')
                    ->image()
                    ->avatar()
                    ->directory('avatars')
                    ->columnSpanFull()
                    ->alignCenter(),

                // Nama Depan & Belakang (Kita gabung jadi Name biar simpel di DB)
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                // Email
                Forms\Components\TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255),

                // Password (Wajib saat create, Opsional saat edit)
                Forms\Components\TextInput::make('password')
                    ->password()
                    ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                    ->dehydrated(fn ($state) => filled($state))
                    ->required(fn (string $context): bool => $context === 'create'),

                // Role Selection (Ini Kuncinya!)
                Forms\Components\Select::make('role')
                    ->options([
                        'admin' => 'Administrator (Order & Banner)',
                        'stock' => 'Stock Staff (Gudang)',
                        // Owner tidak kita masukkan di opsi, biar Owner cuma 1 (Kamu).
                    ])
                    ->required()
                    ->native(false),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Tampilan Avatar Bulat
                Tables\Columns\ImageColumn::make('avatar_url')
                    ->width(50)
                    ->height(50)     
                    ->label('Photo')
                    ->circular()
                    ->defaultImageUrl(url('/images/default-avatar.png')), 
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('email')
                    ->icon('heroicon-m-envelope')
                    ->copyable(),

                // Badge Role dengan Warna-warni
                Tables\Columns\TextColumn::make('role')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'owner' => 'success', // Hijau
                        'admin' => 'warning', // Kuning
                        'stock' => 'info',    // Biru
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                
                // 4. Proteksi: Owner GAK BOLEH dihapus
                Tables\Actions\DeleteAction::make()
                    ->hidden(fn (User $record) => $record->role === 'owner'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}