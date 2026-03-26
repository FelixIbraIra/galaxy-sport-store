<?php

namespace App\Filament\Admin\Pages;

use Filament\Forms\Components\DatePicker;
use Filament\Actions\Action;
use Filament\Pages\Dashboard\Concerns\HasFilters; 
use Filament\Pages\Dashboard\Actions\FilterAction; 
use Illuminate\Support\Facades\Auth;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    use HasFilters;

    protected function getHeaderActions(): array
    {
        return [
            // 1. TOMBOL FILTER (Akan Memunculkan Pop-Up Kalender Rapi)
            FilterAction::make()
                ->form([
                    DatePicker::make('startDate')
                        ->label('Dari Tanggal')
                        ->maxDate(now()),
                    DatePicker::make('endDate')
                        ->label('Sampai Tanggal')
                        ->maxDate(now()),
                ])
                ->visible(fn () => Auth::check() && in_array(Auth::user()->role, ['admin', 'owner'])),

            // 2. TOMBOL UNDUH PDF (Biarkan tetap ada di sebelahnya)
            Action::make('download_report')
                ->label('Unduh Laporan PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('success')
                ->url(route('owner.report.pdf'))
                ->openUrlInNewTab()
                ->visible(fn () => Auth::check() && Auth::user()->role === 'owner'),
        ];
    }
    // public function filtersForm(Form $form): Form
    // {
    //     return $form
    //         ->schema([
    //             Section::make('Filter Laporan')
    //                 ->schema([
    //                     DatePicker::make('startDate')
    //                         ->label('Dari Tanggal')
    //                         ->maxDate(now())
    //                         ->live(), 
    //                         // <-- TAMBAHKAN INI: Agar langsung bereaksi saat dipilih

    //                     DatePicker::make('endDate')
    //                         ->label('Sampai Tanggal')
    //                         ->maxDate(now())
    //                         ->live(),
    //                         // <-- TAMBAHKAN INI: Agar langsung bereaksi saat dipilih
    //                 ])
    //                 ->columns(2)
    //                 ->collapsed() // Mulai dalam keadaan terlipat
    //                 ->visible(fn () => Auth::check() && in_array(Auth::user()->role, ['admin', 'owner'])), // Hanya Admin & Owner yang bisa melihat filter ini
    //         ]);
    // }
}