<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'size',
        'stock',
        'sku',
        'weight',
    ];

    // Jangan lupa import Log di paling atas file:
    // use Illuminate\Support\Facades\Log;

    protected static function booted()
    {
        static::updating(function ($variant) {
            // Cek apakah kolom 'stock' sedang berubah?
            if ($variant->isDirty('stock')) {
                $stokLama = $variant->getOriginal('stock');
                $stokBaru = $variant->stock;
                $selisih = $stokBaru - $stokLama;

                // 🔍 AMBIL DATA PELAKU (BACKTRACE)
                // Kita ambil 20 riwayat panggilan terakhir untuk melihat siapa yang memanggil
                $traces = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 20);
                
                // Cari file proyek kita (abaikan file bawaan Laravel/Vendor biar log gak penuh)
                $callerInfo = "Tidak diketahui";
                foreach ($traces as $trace) {
                    if (isset($trace['file']) && str_contains($trace['file'], 'app/Http/Controllers')) {
                        $callerInfo = $trace['file'] . ' (Baris: ' . $trace['line'] . ')';
                        break; // Ketemu pelakunya, stop looping
                    }
                }

                Log::channel('single')->error("🚨 CCTV STOK BERUBAH! 
                --------------------------------------------------
                ID Varian : {$variant->id}
                Perubahan : $stokLama -> $stokBaru (Nambah: $selisih)
                PELAKU    : $callerInfo
                --------------------------------------------------");
            }
        });
    }
    // RELATIONSHIP

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Mengecek apakah stok sudah mencapai batas minimum (misal: 5)
     */
    public function isLowStock(int $threshold = 5): bool
    {
        return $this->stock <= $threshold;
    }

    /**
     * Memberikan label warna untuk status stok di tampilan admin
     */
    public function getStockStatusLabel(): string
    {
        if ($this->stock <= 0) return 'Habis';
        if ($this->isLowStock()) return 'Menipis';
        return 'Tersedia';
    }
}
