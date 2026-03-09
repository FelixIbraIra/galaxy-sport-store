<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleBuyer
{
    public function handle(Request $request, Closure $next): Response
    {
        // Jika user sudah login, periksa role-nya
        if (Auth::check()) {
            $role = Auth::user()->role;
            
            // Jika dia kurir, tendang balik ke halamannya
            if ($role === 'courier') {
                return redirect()->route('courier.dashboard');
            }
            
            // Jika dia tim internal, tendang ke halaman Admin Panel
            if (in_array($role, ['admin', 'owner', 'stock'])) {
                return redirect('/admin');
            }
            
            // Jika dia pembeli (buyer), biarkan lewat
        }

        // Jika dia belum login (Guest), biarkan lewat untuk melihat-lihat produk
        return $next($request);
    }
}