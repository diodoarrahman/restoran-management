<?php

namespace App\Filament\Widgets;

use App\Models\Pesanan;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;

class PesananStatsWidget extends BaseWidget
{
    protected function getCards(): array
    {
        return [
            Card::make('Pesanan Pending', Pesanan::where('status_pesanan', 'pending')->count())
                ->description('Jumlah pesanan yang masih pending')
                ->descriptionIcon('heroicon-o-clock')
                ->color('warning'),
                
            Card::make('Pesanan Selesai', Pesanan::where('status_pesanan', 'selesai')->count())
                ->description('Jumlah pesanan yang sudah selesai')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color('success'),
        ];
    }
}
