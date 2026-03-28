<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Filament\Panel;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Address;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Team;
use Filament\Models\Contracts\HasAvatar;
use Illuminate\Support\Facades\Storage;


class User extends Authenticatable implements FilamentUser, HasAvatar
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'avatar_url', 
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    // --- LOGIKA SATPAM FILAMENT ---
    // Cek Role user saat ini
    // Jika role-nya 'admin', 'owner', atau 'stock', BOLEH masuk (return true)
    // Jika role-nya 'buyer', DILARANG masuk (return false)
    public function canAccessPanel(Panel $panel): bool
    {
        
        return in_array($this->role, ['admin', 'owner', 'stock']);
    }
        // RELATIONSHIPS

    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    public function courier()
    {
        return $this->hasOne(Courier::class);
    }

    public function cart()
    {
        return $this->hasOne(Cart::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

        // Owner/Admin → data karyawan
    public function team()
    {
        return $this->hasOne(Team::class);
    }

    // Admin → order yang dia tangani
    public function handledOrders()
    {
        return $this->hasMany(Order::class, 'admin_id');
    }
    /**
     * Memberitahu Filament letak foto profil User
     */
    public function getFilamentAvatarUrl(): ?string
    {
        // Jika user punya foto, ambil dari storage public
        if ($this->avatar_url) {
            return Storage::url($this->avatar_url);
        }

        // Jika tidak punya foto, biarkan Filament memunculkan inisial default-nya
        return null; 
    }
}
