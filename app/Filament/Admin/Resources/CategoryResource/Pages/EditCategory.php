<?php

namespace App\Filament\Admin\Resources\CategoryResource\Pages;

use App\Filament\Admin\Resources\CategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCategory extends EditRecord
{
    protected static string $resource = CategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
    public function getBreadcrumbs(): array
    {
        $record = $this->getRecord();
        
        // 1. Awal Breadcrumb: Selalu kembali ke List Semua Kategori Utama
        $breadcrumbs = [
            CategoryResource::getUrl('index') => 'Kategori Utama',
        ];

        // 2. Jika kategori yang sedang dibuka punya Induk (Parent)
        // Maka tambahkan nama Induknya di tengah-tengah breadcrumb
        if ($record->parent) {
            $breadcrumbs[CategoryResource::getUrl('edit', ['record' => $record->parent])] = $record->parent->name;
        }

        // 3. Tambahkan nama kategori yang sedang dibuka saat ini
        $breadcrumbs['#'] = $record->name;

        return $breadcrumbs;
    }
}
