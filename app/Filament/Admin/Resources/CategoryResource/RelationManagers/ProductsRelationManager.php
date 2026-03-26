<?php

namespace App\Filament\Admin\Resources\CategoryResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set; // Helper untuk auto-slug
use Illuminate\Support\Str; // Helper string
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Illuminate\Database\Eloquent\Model;

class ProductsRelationManager extends RelationManager
{
    protected static string $relationship = 'products';
    protected static ?string $title = 'Produk dalam Kategori Ini';
    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        // Tabel Produk HANYA muncul jika kategori ini adalah Sub-Kategori (parent_id TIDAK kosong).
        // Jadi saat admin klik kategori besar (Induk), tabel produk menghilang.
        return !is_null($ownerRecord->parent_id);
    }
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                // --- BAGIAN 1: INFO DASAR PRODUK ---
                Forms\Components\Section::make('Informasi Produk')->schema([
                    
                    TextInput::make('name')
                        ->label('Nama Produk')
                        ->required()
                        ->live(onBlur: true) // Biar Slug otomatis terisi saat ketik nama
                        ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),

                    TextInput::make('slug')
                        ->label('Slug URL')
                        ->required(),

                    Textarea::make('description')
                        ->label('Deskripsi')
                        ->rows(3),

                    TextInput::make('base_price')
                        ->label('Harga Dasar')
                        ->numeric()
                        ->prefix('IDR')
                        ->required(),

                    Select::make('categories')
                        ->label('Kategori Tambahan')
                        ->relationship('categories', 'name') // Menghubungkan ke relasi categories di Model Product
                        ->multiple() // Memungkinkan pilih lebih dari satu
                        ->preload()  // Memuat data kategori agar cepat saat diketik
                        ->searchable()
                        ->helperText('Produk ini otomatis masuk kategori saat ini. Pilih kategori lain jika ingin produk muncul di tempat lain juga (Misal: Futsal Accessories, Basketball Equipment).'),
                        
                    Toggle::make('is_active')
                        ->label('Aktifkan Produk')
                        ->default(true),
                ])->columns(2), // Bagi jadi 2 kolom biar rapi

                // --- BAGIAN 2: VARIAN (SIZE & STOK) ---
                // Ini kuncinya! Kita pakai Repeater untuk input Size & Stok sekaligus.
                // --- BAGIAN 2: VARIAN (SIZE, STOK, SKU, BERAT) ---
                Forms\Components\Section::make('Varian Produk')->schema([
                    
                    Forms\Components\Repeater::make('variants')
                        ->relationship()
                        ->schema([
                            // Baris 1: Ukuran & SKU
                            Forms\Components\Grid::make(2)->schema([
                                TextInput::make('size')
                                    ->label('Ukuran (Size)')
                                    ->placeholder('Contoh: EU 42')
                                    ->required(),
                                
                                TextInput::make('sku')
                                    ->label('Kode SKU (Unik)')
                                    ->placeholder('Contoh: NK-VAPOR-42')
                                    ->unique(ignoreRecord: true) // Cek biar gak ada SKU kembar
                                    ->required(),
                            ]),

                            // Baris 2: Stok & Berat
                            Forms\Components\Grid::make(2)->schema([
                                TextInput::make('stock')
                                    ->label('Stok Awal')
                                    ->numeric()
                                    ->default(0)
                                    ->required(),

                                TextInput::make('weight')
                                    ->label('Berat (Gram)')
                                    ->helperText('1 kg = 1000 gram') // Info helper
                                    ->numeric()
                                    ->default(1000) // Default 1kg sesuai database kamu
                                    ->required(),
                            ]),
                        ])
                        ->columns(1) // Tampilan repeater per item memanjang ke bawah
                        ->addActionLabel('Tambah Varian Lain'),
                        
                ]),

                // --- BAGIAN 3: GAMBAR PRODUK ---
                Forms\Components\Section::make('Galeri Foto')->schema([
                    
                    Forms\Components\Repeater::make('images')
                        ->relationship() // Relasi ke tabel product_images
                        ->schema([
                            Forms\Components\FileUpload::make('image_path')
                                ->label('Upload Gambar')
                                ->image() // Hanya boleh file gambar
                                ->directory('products') // Simpan di folder storage/app/public/products
                                ->imageResizeTargetWidth('1000') // Maksimal lebar 1000px
                                ->imageResizeTargetHeight('1000') // Maksimal tinggi 1000px
                                ->required(),
                        ])
                        ->grid(3) // Tampilan berjejer 3 ke samping
                        ->addActionLabel('Upload Foto Lain'),
                ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                // Tampilkan Gambar Pertama (Thumbnail)
                // Pastikan kamu sudah jalankan: php artisan storage:link
                Tables\Columns\ImageColumn::make('images.image_path')
                    ->label('Foto')
                    ->circular()
                    ->limit(1), // Ambil 1 gambar saja

                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Produk')
                    ->searchable(),
                
                Tables\Columns\TextColumn::make('base_price')
                    ->money('IDR')
                    ->label('Harga'),

                // Hitung total stok dari semua varian
                Tables\Columns\TextColumn::make('variants_sum_stock')
                    ->sum('variants', 'stock')
                    ->label('Total Stok')
                    ->badge(),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Tambah Produk Baru')
                    ->modalWidth('4xl')
                    // 👇 TAMBAHKAN HOOK AFTER INI 👇
                    ->after(function ($record, $livewire) {
                        // Kunci kategori tempat admin berada saat ini agar tidak terhapus
                        $record->categories()->syncWithoutDetaching([$livewire->ownerRecord->id]);
                    }), 
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Edit')
                    ->modalWidth('4xl')
                    // 👇 TAMBAHKAN HOOK AFTER INI 👇
                    ->after(function ($record, $livewire) {
                        $record->categories()->syncWithoutDetaching([$livewire->ownerRecord->id]);
                    }),
                Tables\Actions\DeleteAction::make(),
            ]);
    }
}