<?php

namespace App\Filament\Admin\Widgets;

use App\Models\User;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Filament\Widgets\Concerns\InteractsWithPageFilters; // <-- TAMBAHAN SAKTI

class OwnerTopCustomers extends BaseWidget
{
    use InteractsWithPageFilters; // <-- WAJIB ADA

    protected static ?int $sort = 5; 
    protected int | string | array $columnSpan = 'full';
    protected static ?string $heading = '👑 Top 5 Pelanggan "Sultan" (Loyal Customers)';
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

        return $table
            ->query(
                User::query()
                    ->where('role', 'buyer')
                    ->withSum(['orders as total_spent' => function ($query) use ($validStatuses, $startDate, $endDate) {
                        $query->whereIn('status', $validStatuses);
                        // 👇 Filter Tanggal Disuntikkan
                        if ($startDate) $query->whereDate('created_at', '>=', $startDate);
                        if ($endDate) $query->whereDate('created_at', '<=', $endDate);
                    }], 'total_amount')
                    ->withCount(['orders as total_orders' => function ($query) use ($validStatuses, $startDate, $endDate) {
                        $query->whereIn('status', $validStatuses);
                        // 👇 Filter Tanggal Disuntikkan
                        if ($startDate) $query->whereDate('created_at', '>=', $startDate);
                        if ($endDate) $query->whereDate('created_at', '<=', $endDate);
                    }])
                    ->having('total_spent', '>', 0)
                    ->orderByDesc('total_spent')
                    ->limit(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Nama Pelanggan')->weight('bold')->icon('heroicon-m-star')->color('primary'),
                Tables\Columns\TextColumn::make('email')->label('Email'),
                Tables\Columns\TextColumn::make('total_orders')->label('Jumlah Transaksi')->badge()->color('info')->sortable(),
                Tables\Columns\TextColumn::make('total_spent')->label('Total Dibelanjakan')->money('IDR')->weight('bold')->color('success')->sortable(),
            ])
            ->paginated(false);
    }
}