<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Product;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On; 
use Filament\Widgets\Concerns\InteractsWithPageFilters; 

class OwnerTopProducts extends BaseWidget
{
    use InteractsWithPageFilters; // <-- WAJIB ADA

    protected static ?int $sort = 4; 
    protected int | string | array $columnSpan = 'full'; 
    protected static ?string $heading = '🏆 Top 5 Produk Paling Menghasilkan';
    protected static ?string $pollingInterval = null; // <-- MATIKAN POLLING

    public static function canView(): bool
    {
        return Auth::check() && Auth::user()->role === 'owner';
    }

    #[On('filament::page-filters-applied')]
    public function updateTableWithFilters(array $filters): void
    {
        // 1. Simpan tanggal yang baru dipilih
        $this->filters = $filters;
        
        // 2. Restart mesin tabel agar tidak terjadi error uninitialized!
        $this->resetTable();
    }
    public function table(Table $table): Table
    {
        // <-- TANGKAP TANGGAL
        $startDate = $this->filters['startDate'] ?? null;
        $endDate = $this->filters['endDate'] ?? null;
        $validStatuses = ['paid', 'shipped', 'on_delivery', 'completed'];

        $query = Product::query()
            ->leftJoin('product_variants', 'products.id', '=', 'product_variants.product_id')
            ->leftJoin('order_items', 'product_variants.id', '=', 'order_items.product_variant_id')
            ->leftJoin('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereIn('orders.status', $validStatuses);

        // 👇 Filter Tanggal Disuntikkan pada tabel orders
        if ($startDate) $query->whereDate('orders.created_at', '>=', $startDate);
        if ($endDate) $query->whereDate('orders.created_at', '<=', $endDate);

        return $table
            ->query(
                $query->select(
                        'products.id',
                        'products.name',
                        DB::raw('SUM(order_items.quantity) as total_qty'),
                        DB::raw('SUM(order_items.quantity * order_items.price) as total_revenue')
                    )
                    ->groupBy('products.id', 'products.name')
                    ->orderByDesc('total_revenue')
                    ->limit(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Nama Produk')->weight('bold')->searchable(),
                Tables\Columns\TextColumn::make('total_qty')->label('Terjual (Pcs)')->badge()->color('warning')->sortable(),
                Tables\Columns\TextColumn::make('total_revenue')->label('Total Uang Dihasilkan')->money('IDR')->sortable()->weight('bold')->color('success'),
            ])
            ->paginated(false);
    }
}