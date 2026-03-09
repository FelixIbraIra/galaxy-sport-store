<?php

namespace App\Filament\Admin\Resources\OrderReturnResource\Pages;

use App\Filament\Admin\Resources\OrderReturnResource;
use App\Models\DefectProduct;
use Filament\Resources\Pages\EditRecord;

class EditOrderReturn extends EditRecord
{
    protected static string $resource = OrderReturnResource::class;

    // Fungsi Hook: Dijalankan otomatis SETELAH admin menekan tombol Simpan
    protected function afterSave(): void
    {
        $record = $this->record;

        // Jika Admin menyetujui retur
        if ($record->status === 'approved') {
            
            // Cek apakah barang ini sudah pernah dipindah ke Barang Rusak? 
            // (Untuk mencegah duplikasi jika Admin iseng nge-save 2 kali)
            $alreadyProcessed = DefectProduct::where('order_return_id', $record->id)->exists();
            
            if (!$alreadyProcessed) {
                // Loop semua barang yang diretur di pesanan ini
                foreach ($record->returnItems as $item) {
                    
                    // Masukkan ke Tabel Barang Rusak (Defect Products)
                    DefectProduct::create([
                        'product_variant_id' => $item->orderItem->product_variant_id,
                        'order_return_id' => $record->id,
                        'quantity' => $item->quantity,
                        'reason' => $record->reason,
                    ]);
                    
                }
            }
        }
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}