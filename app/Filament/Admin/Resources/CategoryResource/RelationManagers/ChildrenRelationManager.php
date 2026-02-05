<?php

namespace App\Filament\Admin\Resources\CategoryResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use App\Filament\Admin\Resources\CategoryResource; // Import Resource Induk

class ChildrenRelationManager extends RelationManager
{
    protected static string $relationship = 'children';

    protected static ?string $title = 'Sub Kategori (Folder Anak)';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                    
                Forms\Components\TextInput::make('slug')
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                Tables\Columns\ImageColumn::make('thumbnail') 
                    ->label('Foto')
                    ->circular()
                    ->defaultImageUrl(url('/images/placeholder.png')),
                Tables\Columns\TextColumn::make('name'),
                
                Tables\Columns\TextColumn::make('children_count')
                    ->counts('children')
                    ->label('Anak')
                    ->badge(),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()->label('Buat Sub-Kategori Baru'),
            ])
            ->actions([
                // ⚠️ INI RAHASIANYA:
                // Saat tombol Edit ditekan, dia tidak buka modal popup,
                // tapi Pindah Halaman seolah-olah kita masuk folder itu.
                Tables\Actions\EditAction::make()
                    ->label('Masuk Folder')
                    ->url(fn ($record) => CategoryResource::getUrl('edit', ['record' => $record])),
                
                Tables\Actions\DeleteAction::make(),
            ]);
    }
}