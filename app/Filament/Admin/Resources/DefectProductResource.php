<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\DefectProductResource\Pages;
use App\Models\DefectProduct;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Illuminate\Support\HtmlString;

class DefectProductResource extends Resource
{
    protected static ?string $model = DefectProduct::class;

    protected static ?string $navigationIcon = 'heroicon-o-archive-box-x-mark';
    protected static ?string $navigationLabel = 'Barang Rusak (Defect)';
    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Detail Barang Rusak')
                    ->schema([
                        Forms\Components\TextInput::make('Produk')
                            ->formatStateUsing(fn ($record) => $record?->productVariant?->product?->name . ' (Size: ' . $record?->productVariant?->size . ')')
                            ->disabled()
                            ->columnSpan(2),

                        Forms\Components\TextInput::make('quantity')
                            ->label('Jumlah (Pcs)')
                            ->disabled()
                            ->columnSpan(1),

                        Forms\Components\Textarea::make('reason')
                            ->label('Alasan / Kondisi Kerusakan')
                            ->disabled()
                            ->columnSpanFull(),

                        // 👇 BARU: Menarik Data Foto/Video dari Relasi Pengajuan Retur 👇
                        Forms\Components\Placeholder::make('proof_file')
                            ->label('Bukti Kerusakan (Foto/Video)')
                            ->content(function ($record) {
                                // Cek apakah ada relasi ke retur dan apakah file buktinya ada
                                if (!$record || !$record->orderReturn || empty($record->orderReturn->proof_file)) {
                                    return new HtmlString('<p class="text-gray-500 italic">Tidak ada bukti yang dilampirkan.</p>');
                                }
                                
                                $html = '<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">';
                                foreach ($record->orderReturn->proof_file as $file) {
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
                            ->columnSpanFull(),
                    ])->columns(3)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('productVariant.product.name')
                    ->label('Nama Produk')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('productVariant.size')
                    ->label('Size')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('quantity')
                    ->label('Qty')
                    ->badge()
                    ->color('danger'),

                Tables\Columns\TextColumn::make('reason')
                    ->label('Keterangan Rusak')
                    ->limit(40)
                    ->searchable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Masuk Gudang')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make()->label('Detail')->color('info'),
                Tables\Actions\DeleteAction::make()->label('Buang Permanen'), 
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDefectProducts::route('/'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}