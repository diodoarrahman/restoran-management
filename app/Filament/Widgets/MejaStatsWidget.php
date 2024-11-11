<?php

namespace App\Filament\Widgets;

use App\Models\Meja;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;

class MejaStatsWidget extends BaseWidget
{
    protected function getCards(): array
    {
        return [
            Card::make('Meja Tersedia', Meja::where('status', 'tersedia')->count())
                ->description('Jumlah meja yang belum dipesan')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color('success'),
                
            Card::make('Meja Dipesan', Meja::where('status', 'dipesan')->count())
                ->description('Jumlah meja yang sedang dipesan')
                ->descriptionIcon('heroicon-o-x-circle')
                ->color('danger'),
        ];
    }
}
