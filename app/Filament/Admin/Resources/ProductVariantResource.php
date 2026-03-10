<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\ProductVariantResource\Pages;
use App\Models\ProductVariant;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth; // <--- Import Auth

class ProductVariantResource extends Resource
{
    protected static ?string $model = ProductVariant::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';
    protected static ?string $navigationLabel = 'Cek Stok';
    protected static ?string $modelLabel = 'Stok Barang';

    public static function getNavigationBadge(): ?string
    {
        // Hitung stok kritis (<= 5)
        $criticalStock = static::getModel()::where('stock', '<=', 5)->count();
        
        // Hitung stok menipis (6 sampai 10)
        $warningStock = static::getModel()::where('stock', '>', 5)->where('stock', '<=', 10)->count();

        // Logika penggabungan teks
        if ($criticalStock > 0 && $warningStock > 0) {
            return "{$criticalStock} Kritis | {$warningStock} Menipis";
        } elseif ($criticalStock > 0) {
            return "{$criticalStock} Kritis";
        } elseif ($warningStock > 0) {
            return "{$warningStock} Menipis";
        }

        return null; // Sembunyikan jika stok aman semua
    }

    public static function getNavigationBadgeColor(): ?string
    {
        $criticalStock = static::getModel()::where('stock', '<=', 5)->count();
        
        // Jika ada yang kritis, paksa warna merah. Jika tidak, pakai kuning.
        if ($criticalStock > 0) {
            return 'danger'; 
        }
        
        return 'warning'; 
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('product_name_display')
                    ->label('Nama Produk')
                    ->formatStateUsing(fn ($record) => $record?->product?->name)
                    ->disabled() // Kunci kotaknya
                    ->dehydrated(false) // Mencegah Filament mengirim data ini ke database saat di-save
                    ->hidden(fn() => Auth::user()->role === 'admin'),

                TextInput::make('size')
                    ->label('Ukuran')
                    ->disabled()
                    ->hidden(fn() => Auth::user()->role === 'admin'),

                TextInput::make('stock')
                    ->label('Stok Fisik')
                    ->numeric()
                    ->required()
                    ->hidden(fn() => Auth::user()->role === 'admin'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('product.name')
                    ->label('Produk')
                    ->searchable()
                    ->sortable(),


                TextColumn::make('size')
                    ->label('Size')
                    ->sortable(),

                TextColumn::make('stock')
                    ->label('Sisa Stok')
                    ->sortable()
                    ->badge()
                    ->color(fn(string $state): string => match (true) {
                        $state <= 5 => 'danger',
                        $state <= 10 => 'warning',
                        default => 'success',
                    }),
            ])
            ->defaultSort('stock', 'asc')
            ->filters([
                Tables\Filters\Filter::make('low_stock')
                    ->label('⚠️ Stok Kritis (<= 5)')
                    ->query(fn(Builder $query) => $query->where('stock', '<=', 5)),
            ])
            ->actions([
                // 🔥 LOGIKA KUNCI: Sembunyikan tombol Edit kalau user = admin
                Tables\Actions\EditAction::make()
                    ->label('Update Stok')
                    ->hidden(fn() => Auth::user()->role === 'admin'),
            ])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProductVariants::route('/'),
            'edit' => Pages\EditProductVariant::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        $user = Auth::user();

        return $user && in_array(Auth::user()->role, ['admin', 'stock']);
    }
}
