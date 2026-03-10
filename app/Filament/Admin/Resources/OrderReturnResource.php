<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\OrderReturnResource\Pages;
use App\Models\OrderReturn;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Facades\Auth;

class OrderReturnResource extends Resource
{
    protected static ?string $model = OrderReturn::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-path-rounded-square';
    protected static ?string $navigationLabel = 'Order Returns';
    protected static ?int $navigationSort = 4;

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::where('status', 'pending')->count();
        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // SECTION 1: INFO UTAMA
                Forms\Components\Section::make('Informasi Pengajuan Retur')
                    ->description('Data yang dikirimkan oleh pembeli (Tidak dapat diubah)')
                    ->schema([
                        Forms\Components\Select::make('order_id')
                            ->relationship('order', 'id')
                            ->label('Order ID')
                            ->disabled(),
                            
                        Forms\Components\Select::make('user_id')
                            ->relationship('user', 'name')
                            ->label('Nama Pembeli')
                            ->disabled(),
                            
                        Forms\Components\Textarea::make('reason')
                            ->label('Alasan Retur')
                            ->columnSpanFull()
                            ->disabled(),
                    ])->columns(2),

                // SECTION 2: BARANG & BUKTI (BARU)
                Forms\Components\Section::make('Detail Barang & Bukti Kerusakan')
                    ->schema([
                        // Tampilkan daftar barang yang diretur menggunakan Repeater
                        Forms\Components\Repeater::make('returnItems')
                            ->label('Daftar Produk yang Diretur')
                            ->relationship('returnItems')
                            ->schema([
                                Forms\Components\Placeholder::make('product_info')
                                    ->label('Produk & Size')
                                    ->content(fn ($record) => $record?->orderItem?->productVariant?->product?->name . ' (Size: ' . $record?->orderItem?->productVariant?->size . ')')
                                    ->columnSpan(3),
                                    
                                Forms\Components\TextInput::make('quantity')
                                    ->label('Qty Retur')
                                    ->disabled()
                                    ->columnSpan(1),
                            ])
                            ->columns(4)
                            ->disableItemCreation()
                            ->disableItemDeletion()
                            ->disableItemMovement(),

                        // Tombol Canggih: Modal Pop-up Lihat Multi-Bukti
                        Forms\Components\Actions::make([
                            Forms\Components\Actions\Action::make('view_proofs')
                                ->label('Lihat File Bukti (Foto/Video)')
                                ->icon('heroicon-o-eye')
                                ->color('info')
                                ->modalHeading('Bukti Kerusakan')
                                ->modalSubmitAction(false)
                                ->modalCancelActionLabel('Tutup')
                                ->modalContent(function ($record) {
                                    if (!$record || empty($record->proof_file)) {
                                        return new HtmlString('<p class="text-gray-500">Tidak ada bukti yang dilampirkan.</p>');
                                    }
                                    
                                    $html = '<div class="grid grid-cols-1 md:grid-cols-2 gap-4">';
                                    foreach ($record->proof_file as $file) {
                                        $url = asset('storage/' . $file);
                                        // Jika file berupa video mp4
                                        if (Str::endsWith(strtolower($file), '.mp4')) {
                                            $html .= "<video controls src='{$url}' class='w-full rounded-xl border border-gray-200 shadow-sm'></video>";
                                        } else {
                                            // Jika file berupa gambar
                                            $html .= "<a href='{$url}' target='_blank'><img src='{$url}' class='w-full h-48 object-cover rounded-xl border border-gray-200 shadow-sm hover:opacity-80 transition' /></a>";
                                        }
                                    }
                                    $html .= '</div>';
                                    
                                    return new HtmlString($html);
                                })
                        ])->columnSpanFull(),
                    ]),

                // SECTION 3: TINDAKAN ADMIN
                Forms\Components\Section::make('Tindakan Admin')
                    ->description('Keputusan penolakan atau persetujuan retur')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('Status Konfirmasi')
                            ->options([
                                'pending' => 'Pending (Menunggu)',
                                'approved' => 'Approved (Disetujui - Pindahkan ke Barang Rusak)',
                                'rejected' => 'Rejected (Ditolak)',
                            ])
                            ->required()
                            ->native(false)
                            ->helperText('Perhatian: Jika disetujui, barang otomatis masuk ke daftar Barang Rusak.'),
                            
                        Forms\Components\Textarea::make('admin_notes')
                            ->label('Catatan Admin')
                            ->placeholder('Contoh: Retur ditolak karena kerusakan akibat kesalahan pembeli...')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order.id')->label('Order ID')->searchable()->sortable()->weight('bold'),
                Tables\Columns\TextColumn::make('user.name')->label('Pembeli')->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                    })
                    ->formatStateUsing(fn (string $state): string => strtoupper($state)),
                Tables\Columns\TextColumn::make('created_at')->label('Tgl Pengajuan')->dateTime('d M Y, H:i')->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([
                Tables\Actions\EditAction::make()->label('Review / Proses'),
            ]);
    }

    public static function getRelations(): array { return []; }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrderReturns::route('/'),
            'edit' => Pages\EditOrderReturn::route('/{record}/edit'),
        ];
    }
    
    public static function canCreate(): bool { return false; }

    public static function canViewAny(): bool
    {
        // Hanya user dengan role 'admin' yang bisa melihat dan mengakses menu ini
        return Auth::check() && Auth::user()->role === 'admin';
    }
}