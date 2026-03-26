<?php

namespace App\Filament\Admin\Resources\Orders\Schemas;

use App\Models\Courier;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form; 
use Filament\Forms\Get;
use Illuminate\Support\Str;
use Illuminate\Support\HtmlString;
class OrderForm
{
    // Method ini harus menerima Form $form
    public static function configure(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(3)
                    ->schema([
                        // --- KOLOM KIRI (Input Data) ---
                        Section::make('Manajemen Pesanan')
                            ->schema([
                                
                                // 1. Status Order (Tetap di tabel orders)
                                Select::make('status')
                                    ->label('Status Pesanan')
                                    ->options([
                                        'pending' => 'Pending (Menunggu Bayar)',
                                        'paid' => 'Paid (Sudah Dibayar)',
                                        'on_delivery' => 'Shipped (Dikirim)',
                                        'cancelled' => 'Cancelled (Dibatalkan)',
                                        'completed' => 'Completed (Selesai)',
                                    ])
                                    ->required()
                                    ->live(),

                                // 2. DATA PENGIRIMAN (Disimpan ke tabel shipments)
                                Fieldset::make('Data Pengiriman')
                                    ->relationship('shipment') 
                                    ->schema([
                                        // Hidden field untuk memuaskan database yang butuh kolom 'courier'
                                        Hidden::make('courier')
                                            ->default('Kurir Internal'),

                                        // SIHIR FILAMENT: Dropdown Kurir Pintar
                                        Select::make('courier_id')
                                            ->label('Tugaskan ke Kurir Internal')
                                            ->options(function ($livewire) {
                                                // 1. Ambil data pesanan dan alamat pembeli saat ini
                                                $order = $livewire->getRecord();
                                                $snapshot = $order ? $order->address_snapshot : '';

                                                // 2. Ambil semua kurir yang sedang aktif
                                                $couriers = Courier::with('user')->where('is_active', true)->get();

                                                $matched = [];
                                                $others = [];

                                                // 3. Looping dan cocokkan area
                                                foreach ($couriers as $courier) {
                                                    $name = $courier->user->name ?? 'Tanpa Nama';
                                                    $label = "{$name} - Area: {$courier->coverage_district}";

                                                    // Jika kecamatan kurir ADA di dalam teks alamat pembeli (stripos = kebal huruf besar/kecil)
                                                    if ($snapshot && $courier->coverage_district && stripos($snapshot, $courier->coverage_district) !== false) {
                                                        $matched[$courier->user_id] = "⭐ {$label} (Terdekat/Sesuai Area)";
                                                    } else {
                                                        $others[$courier->user_id] = $label;
                                                    }
                                                }

                                                // 4. Gabungkan (Yang cocok ditaruh di urutan paling atas)
                                                return $matched + $others;
                                            })
                                            ->searchable()
                                            ->required()
                                            ->placeholder('Pilih Kurir Pengantar...'),

                                        TextInput::make('tracking_number')
                                            ->label('Nomor Resi / ID Tugas')
                                            // Auto-generate resi internal agar admin tidak perlu ngetik manual
                                            ->default(fn() => 'GLX-' . strtoupper(Str::random(8))) 
                                            ->required(),
                                    ])
                                    ->visible(fn (Get $get, ?object $record) => 
                                        in_array($get('status'), ['on_delivery', 'completed']) || 
                                        ($record && $record->shipment()->exists())
                                    ),
                                ])->columnSpan(2),

                        // --- KOLOM KANAN (Info Read-Only) ---
                        Section::make('Ringkasan Info')
                            ->schema([
                                Placeholder::make('created_at')
                                    ->label('Tanggal Order')
                                    ->content(fn ($record) => $record?->created_at?->format('d M Y, H:i')),  

                                Placeholder::make('order_items')
                                    ->label('Daftar Produk Dibeli')
                                    ->content(function ($record) {
                                        if (!$record || !$record->items) return '-';
                                        
                                        $html = '<ul class="list-disc pl-4 space-y-2 text-sm">';
                                        foreach ($record->items as $item) {
                                            $name = $item->product_name ?? $item->productVariant?->product?->name ?? 'Produk';
                                            $size = $item->productVariant?->size ?? '-';
                                            $qty = $item->quantity;
                                            $html .= "<li><strong>{$name}</strong> <br> <span class='text-gray-500'>Size: {$size} | Qty: {$qty} pcs</span></li>";
                                        }
                                        $html .= '</ul>';
                                        
                                        return new HtmlString($html);
                                    }),

                                Placeholder::make('total_amount')
                                    ->label('Total Tagihan')
                                    ->content(fn ($record) => 'Rp ' . number_format($record?->total_amount, 0, ',', '.')),

                                Placeholder::make('buyer')
                                    ->label('Nama Pembeli')
                                    ->content(fn ($record) => $record?->user?->name),

                                Placeholder::make('address')
                                    ->label('Alamat Pengiriman')
                                    ->content(function ($record) {
                                        return str_replace(['"', '{', '}'], '', $record?->address_snapshot);
                                    }),
                            ])->columnSpan(1),
                    ]),
            ]);
    }
}