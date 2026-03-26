<?php

namespace App\Filament\Admin\Resources\Orders\Tables;

use App\Models\Order;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action; 
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\EditAction; 
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Filters\SelectFilter; // <--- Import Filter

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // 1. Order ID (Dibuat gaya Invoice)
                TextColumn::make('id')
                    ->label('Order ID')
                    ->formatStateUsing(fn ($state) => '#TRX-' . $state)
                    ->fontFamily('mono')
                    ->sortable()
                    ->searchable(),

                // 2. Nama Customer
                TextColumn::make('user.name')
                    ->label('Customer')
                    ->sortable()
                    ->searchable(),

                // 3. Total Harga (Bold biar jelas)
                TextColumn::make('total_amount')
                    ->label('Total Tagihan')
                    ->money('IDR')
                    ->weight('bold')
                    ->sortable(),

                // 4. Status (Warna Warni)
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',   // Kuning
                        'paid' => 'success',      // Hijau (Uang Masuk)
                        'shipped' => 'info',      // Biru (Jalan)
                        'on_delivery' => 'info',  // Biru
                        'completed' => 'success', // Hijau
                        'cancelled' => 'danger',  // Merah
                        default => 'gray',
                    }),

                // 5. Tanggal
                TextColumn::make('created_at')
                    ->label('Tanggal Order')
                    ->dateTime('d M Y, H:i')
                    ->timezone('Asia/Jakarta')
                    ->sortable(),
            ])
            ->filters([
                // Filter Dropdown Status
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending (Belum Bayar)',
                        'paid' => 'Paid (Siap Kirim)',
                        'on_delivery' => 'Shipped (Sedang Dikirim)',
                        'cancelled' => 'Dibatalkan',
                    ])
                    ->label('Filter Status'),
            ])
            ->actions([
                EditAction::make()->label('Proses Order'),
                Action::make('print')
                    ->label('Print')
                    ->icon('heroicon-o-printer')
                    ->url(fn (Order $record) => route('admin.invoices.print', $record))
                    ->openUrlInNewTab(), 
            ])
            ->bulkActions([ 
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}