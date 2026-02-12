<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\BannerResource\Pages;
use App\Models\Banner;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class BannerResource extends Resource
{
    protected static ?string $model = Banner::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo'; // Ikon Foto
    protected static ?string $navigationLabel = 'Promo Banner';
    // protected static ?string $navigationGroup = 'Content'; // Grup Menu Baru

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Banner Details')
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->label('Judul Promo'),

                        TextInput::make('subtitle')
                            ->label('Sub Judul (Opsional)')
                            ->maxLength(255),

                        Forms\Components\FileUpload::make('image')
                            ->image()
                            ->directory('banners') // Disimpan di folder storage/app/public/banners
                            ->required()
                            ->columnSpanFull(),
                    ])->columns(2),

                Forms\Components\Section::make('Action Button')
                    ->schema([
                        Forms\Components\TextInput::make('button_text')
                            ->default('Shop Now')
                            ->required(),

                        Forms\Components\TextInput::make('button_url')
                            ->label('Link Tujuan (URL)')
                            ->placeholder('Contoh: /products atau https://google.com')
                            ->required(),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Aktifkan Banner?')
                            ->default(true)
                            ->onColor('success')
                            ->offColor('danger'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->width(100)
                    ->label('Preview'),

                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->label('Status'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListBanners::route('/'),
            'create' => Pages\CreateBanner::route('/create'),
            'edit' => Pages\EditBanner::route('/{record}/edit'),
        ];
    }

    // Hanya Admin dan Owner yang boleh atur Banner
    public static function canViewAny(): bool
    {
        $user = Auth::user();

        return $user && in_array(Auth::user()->role, ['owner', 'admin']);
    }
}
