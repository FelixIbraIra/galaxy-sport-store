<?php

namespace App\Filament\Admin\Resources\Orders;

use App\Filament\Admin\Resources\Orders\Pages\CreateOrder;
use App\Filament\Admin\Resources\Orders\Pages\EditOrder;
use App\Filament\Admin\Resources\Orders\Pages\ListOrders;
use App\Filament\Admin\Resources\Orders\Schemas\OrderForm;
use App\Filament\Admin\Resources\Orders\Tables\OrdersTable;
use App\Models\Order;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder; // <--- WAJIB IMPORT INI
use Illuminate\Support\Facades\Auth; // <--- Import Auth

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?string $navigationLabel = 'Order Masuk';
    protected static ?string $slug = 'orders';
    protected static ?string $recordTitleAttribute = 'id';
    protected static ?int $navigationSort = 1;

    // 🔥 FITUR TURBO: Ambil data User & Item sekaligus biar gak lemot
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['user', 'items']) 
            ->latest();
    }

    public static function canViewAny(): bool
    {
        $user = Auth::user();
        return $user && in_array($user->role, ['admin']);
    }

    public static function form(Form $form): Form
    {
        return OrderForm::configure($form);
    }

    public static function table(Table $table): Table
    {
        return OrdersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrders::route('/'),
            'create' => CreateOrder::route('/create'),
            'edit' => EditOrder::route('/{record}/edit'),
        ];
    }
    public static function getNavigationBadge(): ?string
    {
        // Menghitung jumlah order yang statusnya 'paid'
        // Kamu bisa ganti ke 'pending' atau gabungan keduanya kalau mau
        return static::getModel()::where('status', 'paid')->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        // Warna merah (danger) agar mencolok perhatian Admin
        return static::getModel()::where('status', 'paid')->count() > 0 ? 'danger' : 'gray';
    }
}