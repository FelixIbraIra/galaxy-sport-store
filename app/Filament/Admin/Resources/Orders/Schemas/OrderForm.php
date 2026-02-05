<?php

namespace App\Filament\Admin\Resources\Orders\Schemas;

use Filament\Forms\Form; // <--- Pastikan ini Form
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Grid;
use Filament\Forms\Get;

class OrderForm
{
    // Method ini harus menerima Form $form
    public static function configure(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(3)
                    ->schema([
                        // --- KOLOM KIRI (Input Data) ---
                        Section::make('Manajemen Pesanan')
                            ->schema([
                                
                                // 1. Status Order (Tetap di tabel orders)
                                Select::make('status')
                                    ->label('Status Pesanan')
                                    ->options([
                                        'pending' => 'Pending (Menunggu Bayar)',
                                        'paid' => 'Paid (Sudah Dibayar)',
                                        'on_delivery' => 'Shipped (Dikirim)',
                                        'cancelled' => 'Cancelled (Dibatalkan)',
                                        'completed' => 'Completed (Selesai)',
                                    ])
                                    ->required()
                                    ->live(),

                                // 2. DATA PENGIRIMAN (Disimpan ke tabel shipments)
                                Fieldset::make('Data Pengiriman')
                                    ->relationship('shipment') 
                                    ->schema([
                                        TextInput::make('courier')
                                            ->label('Kurir Ekspedisi')
                                            ->placeholder('Contoh: JNE, J&T')
                                            ->required(),

                                        TextInput::make('tracking_number')
                                            ->label('Nomor Resi')
                                            ->placeholder('Masukkan nomor resi')
                                            ->required(),
                                    ])
                                    ->visible(fn (Get $get, ?object $record) => 
                                        in_array($get('status'), ['shipped', 'completed', 'on_delivery']) || 
                                        ($record && $record->shipment()->exists())
                                    ),

                            ])->columnSpan(2),

                        // --- KOLOM KANAN (Info Read-Only) ---
                        Section::make('Ringkasan Info')
                            ->schema([
                                Placeholder::make('created_at')
                                    ->label('Tanggal Order')
                                    ->content(fn ($record) => $record?->created_at?->format('d M Y, H:i')),

                                Placeholder::make('total_amount')
                                    ->label('Total Tagihan')
                                    ->content(fn ($record) => 'Rp ' . number_format($record?->total_amount, 0, ',', '.')),

                                Placeholder::make('buyer')
                                    ->label('Nama Pembeli')
                                    ->content(fn ($record) => $record?->user?->name),

                                Placeholder::make('address')
                                    ->label('Alamat Pengiriman')
                                    ->content(function ($record) {
                                        return str_replace(['"', '{', '}'], '', $record?->address_snapshot);
                                    }),
                            ])->columnSpan(1),
                    ]),
            ]);
    }
}