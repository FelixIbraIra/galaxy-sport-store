<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\OrderReturnResource\Pages;
use App\Models\OrderReturn;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class OrderReturnResource extends Resource
{
    protected static ?string $model = OrderReturn::class;

    // Ikon panah memutar khas retur/refresh
    protected static ?string $navigationIcon = 'heroicon-o-arrow-path-rounded-square';
    protected static ?string $navigationLabel = 'Order Returns';
    protected static ?int $navigationSort = 4;

    // Menampilkan angka badge (Hanya hitung yang statusnya 'pending')
    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::where('status', 'pending')->count();
        
        return $count > 0 ? (string) $count : null;
    }

    // Mengubah warna badge menjadi merah (danger)
    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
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
                            
                        // Fitur canggih FileUpload Filament: bisa buka/download gambar & video
                        Forms\Components\FileUpload::make('proof_file')
                            ->label('Bukti (Foto/Video)')
                            ->disk('public')
                            ->directory('returns')
                            ->openable()
                            ->downloadable()
                            ->columnSpanFull()
                            ->disabled(),
                    ])->columns(2),

                Forms\Components\Section::make('Tindakan Admin')
                    ->description('Keputusan penolakan atau persetujuan retur')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('Status Konfirmasi')
                            ->options([
                                'pending' => 'Pending (Menunggu)',
                                'approved' => 'Approved (Disetujui)',
                                'rejected' => 'Rejected (Ditolak)',
                            ])
                            ->required()
                            ->native(false),
                            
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
                Tables\Columns\TextColumn::make('order.id')
                    ->label('Order ID')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                    
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Pembeli')
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                    })
                    ->formatStateUsing(fn (string $state): string => strtoupper($state)),
                    
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tgl Pengajuan')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('Review / Proses'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrderReturns::route('/'),
            'edit' => Pages\EditOrderReturn::route('/{record}/edit'),
        ];
    }
    
    // Matikan fitur "Create" karena retur hanya dibuat oleh pembeli dari depan
    public static function canCreate(): bool
    {
        return false;
    }
}