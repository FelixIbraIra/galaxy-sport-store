<?php

namespace App\Filament\Admin\Pages;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    use HasFiltersForm;

    public function filtersForm(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Filter Laporan')
                    ->schema([
                        DatePicker::make('startDate')
                            ->label('Dari Tanggal'),
                            // ->live(), 
                            // <-- TAMBAHKAN INI: Agar langsung bereaksi saat dipilih

                        DatePicker::make('endDate')
                            ->label('Sampai Tanggal')
                            // ->live(), // <-- TAMBAHKAN INI: Agar langsung bereaksi saat dipilih
                    ])
                    ->columns(2),
            ]);
    }
}