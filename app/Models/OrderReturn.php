<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class OrderReturn extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'user_id',
        'reason',
        'proof_file',
        'status',
        'admin_notes',
    ];

    // Beri tahu Laravel bahwa proof_file adalah kumpulan array (JSON)
    protected $casts = [
        'proof_file' => 'array', 
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi BARU: 1 Pengajuan Retur punya banyak Detail Barang yang diretur
    public function returnItems()
    {
        return $this->hasMany(OrderReturnItem::class);
    }
}