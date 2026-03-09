<?php

namespace App\Filament\Admin\Resources\DefectProductResource\Pages;

use App\Filament\Admin\Resources\DefectProductResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDefectProduct extends EditRecord
{
    protected static string $resource = DefectProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
