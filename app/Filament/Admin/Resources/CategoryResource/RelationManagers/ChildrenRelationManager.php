<?php

namespace App\Filament\Admin\Resources\CategoryResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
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
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                    
                TextInput::make('slug')
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                ImageColumn::make('thumbnail') 
                    ->label('Foto')
                    ->circular()
                    ->defaultImageUrl(url('/images/placeholder.png')),
                TextColumn::make('name'),
                
                TextColumn::make('children_count')
                    ->counts('children')
                    ->label('Anak')
                    ->badge(),
            ])
            ->headerActions([
                CreateAction::make()->label('Buat Sub-Kategori Baru'),
            ])
            ->actions([
                // ⚠️ INI RAHASIANYA:
                // Saat tombol Edit ditekan, dia tidak buka modal popup,
                // tapi Pindah Halaman seolah-olah kita masuk folder itu.
                EditAction::make()
                    ->label('Masuk Folder')
                    ->url(fn ($record) => CategoryResource::getUrl('edit', ['record' => $record])),
                
                DeleteAction::make(),
            ]);
    }
}