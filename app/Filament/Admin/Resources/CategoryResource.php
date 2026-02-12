<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\CategoryResource\Pages;
use App\Filament\Admin\Resources\CategoryResource\RelationManagers;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $navigationIcon = 'heroicon-o-folder'; // Ikon Folder
    protected static ?string $navigationLabel = 'Kategori Produk';
    // protected static ?string $navigationGroup = 'Gudang'; // Kelompokkan menu

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Nama Kategori')
                    ->required()
                    ->maxLength(255),
                
                Forms\Components\TextInput::make('slug')
                    ->label('Slug URL')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Toggle::make('is_active')
                    ->label('Aktifkan')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            // ⚠️ PENTING: Filter agar cuma menampilkan Induk (Parent Kosong)
            ->modifyQueryUsing(fn (Builder $query) => $query->whereNull('parent_id'))
            
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Kategori Utama')
                    ->searchable(),
                
                Tables\Columns\TextColumn::make('children_count')
                    ->counts('children')
                    ->label('Jumlah Sub-Kategori')
                    ->badge(),
            ])
            ->actions([
                // Tombol Edit kita ganti labelnya jadi "Buka"
                Tables\Actions\EditAction::make()->label('Buka Folder'),
            ]);
    }

    public static function getRelations(): array
    {
        // ⚠️ PENTING: Daftarkan Tab Anak & Produk di sini
        return [
            RelationManagers\ChildrenRelationManager::class,
            RelationManagers\ProductsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }

    // 🔒 SATPAM ROLE STOCK & OWNER
    public static function canViewAny(): bool
    {
        $user = Auth::user();
        return $user && in_array($user->role, ['stock', 'owner']);
    }
}