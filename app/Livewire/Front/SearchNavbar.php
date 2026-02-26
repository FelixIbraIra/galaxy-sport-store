<?php
namespace App\Livewire\Front;

use App\Models\Product;
use Livewire\Component;

class SearchNavbar extends Component
{
    public $search = '';

    public function render()
    {
        $results = [];

        // Hanya cari jika karakter lebih dari 2 agar tidak berat
        if (strlen($this->search) >= 2) {
            $results = Product::where('name', 'like', '%' . $this->search . '%')
                ->where('is_active', true)
                ->take(5) // Batasi 5 untuk dropdown biar cantik
                ->get();
        }

        return view('livewire.front.search-navbar', [
            'results' => $results
        ]);
    }

    public function goToSearch()
    {
        // Fungsi ini dipanggil saat user tekan Enter
        return redirect()->route('home', ['search' => $this->search]);
    }
}