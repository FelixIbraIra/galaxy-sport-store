<?php

namespace App\Filament\Admin\Resources\CategoryResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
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

    public static function canViewForRecord(\Illuminate\Database\Eloquent\Model $ownerRecord, string $pageClass): bool
    {
        
        // Tabel Sub-Kategori HANYA muncul jika kategori ini adalah Kategori Utama (parent_id KOSONG).
        // Jadi saat admin sudah masuk ke sub-kategori, menu tambah sub-kategori lagi tidak akan muncul.
        return is_null($ownerRecord->parent_id);
    }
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