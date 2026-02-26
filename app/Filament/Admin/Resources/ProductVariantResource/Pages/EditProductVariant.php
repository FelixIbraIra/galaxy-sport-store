<?php

namespace App\Filament\Admin\Resources\ProductVariantResource\Pages;

use App\Filament\Admin\Resources\ProductVariantResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Actions\DeleteAction;

class EditProductVariant extends EditRecord
{
    protected static string $resource = ProductVariantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
