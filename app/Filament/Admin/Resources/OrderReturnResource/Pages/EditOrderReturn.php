<?php

namespace App\Filament\Admin\Resources\OrderReturnResource\Pages;

use App\Filament\Admin\Resources\OrderReturnResource;
use App\Models\DefectProduct;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Shipment;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Str;

class EditOrderReturn extends EditRecord
{
    protected static string $resource = OrderReturnResource::class;

    protected function afterSave(): void
    {
        $record = $this->record;

        if ($record->status === 'approved') {
            
            // Pelindung Utama: Cek jika sudah pernah dipindah ke Barang Rusak
            // Ini otomatis mencegah duplikasi pesanan kloning juga!
            $alreadyProcessed = DefectProduct::where('order_return_id', $record->id)->exists();
            
            if (!$alreadyProcessed) {
                
                $originalOrder = $record->order;

                // --- 1. BUAT ORDER PENGGANTI ---
                // Sesuai dengan $fillable di Order.php (tanpa kolom notes)
                $replacementOrder = Order::create([
                    'user_id'          => $originalOrder->user_id,
                    'address_snapshot' => $originalOrder->address_snapshot, // Akan otomatis jadi array/JSON
                    'shipping_cost'    => 0,
                    'subtotal'         => 0,
                    'total_amount'     => 0,
                    'status'           => 'on_delivery',
                ]);

                // --- 2. LOOP SEMUA BARANG YANG DIRETUR ---
                foreach ($record->returnItems as $item) {
                    
                    $originalItem = $item->orderItem;
                    $variantModel = $originalItem->productVariant;

                    // A. Masukkan ke Tabel Barang Rusak (Logika Aslimu)
                    DefectProduct::create([
                        'product_variant_id' => $originalItem->product_variant_id,
                        'order_return_id'    => $record->id,
                        'quantity'           => $item->quantity,
                        'reason'             => $record->reason,
                    ]);

                    // B. Kloning Order Item Lengkap
                    // Sesuai dengan $fillable di OrderItem.php
                    OrderItem::create([
                        'order_id'           => $replacementOrder->id,
                        'product_variant_id' => $originalItem->product_variant_id,
                        'quantity'           => $item->quantity,
                        'price'              => 0, // Gratis
                        'weight'             => $originalItem->weight,       // Ambil histori berat dari item lama
                    ]);

                    // C. Potong Stok Gudang
                    if ($variantModel && $variantModel->stock >= $item->quantity) {
                        $variantModel->decrement('stock', $item->quantity);
                    } elseif ($variantModel) {
                        $variantModel->update(['stock' => 0]);
                    }
                }

                // --- 3. BUAT TUGAS PENGIRIMAN UNTUK KURIR ---
                // Sesuai dengan $fillable di Shipment.php
                Shipment::create([
                    'order_id'        => $replacementOrder->id,
                    'courier_id'      => $originalOrder->shipment->courier_id ?? 2, // Pastikan ID ini merujuk ke User Kurir yang benar di databasemu!
                    'tracking_number' => 'REP-' . strtoupper(Str::random(10)),
                    'courier'         => 'Galaxy Express Return',
                ]);
            }
        }
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}