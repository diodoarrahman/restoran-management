<?php

namespace App\Filament\Widgets;

use App\Models\Pesanan;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;

class PendapatanWidget extends BaseWidget
{
    protected function getCards(): array
    {
        return [
            Card::make('Total Pendapatan', 'Rp' . number_format(Pesanan::sum('total_harga'), 0, ',', '.'))
                ->description('Pendapatan total dari semua pesanan')
                ->descriptionIcon('heroicon-o-currency-dollar')
                ->color('primary'),
        ];
    }
}
