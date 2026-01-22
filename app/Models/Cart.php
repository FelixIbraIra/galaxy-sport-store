<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

// IMPORT
use App\Models\User;
use App\Models\CartItem;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_id',
        'is_active',
    ];

    /**
     * Cart milik satu user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Cart punya banyak item
     */
    public function items()
    {
        return $this->hasMany(CartItem::class);
    }
}
