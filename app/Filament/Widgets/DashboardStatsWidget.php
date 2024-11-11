<?php

namespace App\Filament\Widgets;

use App\Models\Meja;
use App\Models\Pesanan;
use Filament\Widgets\LineChartWidget;
use Filament\Widgets\PieChartWidget;

class DashboardStatsWidget extends PieChartWidget
{
    protected static ?string $heading = 'Rangkuman Pesanan';

    protected function getData(): array
    {
        return [
            'labels' => ['Meja Tersedia', 'Meja Dipesan'],
            'datasets' => [
                [
                    'label' => 'Status Meja',
                    'data' => [
                        Meja::where('status', 'tersedia')->count(),
                        Meja::where('status', 'dipesan')->count(),
                    ],
                    'backgroundColor' => ['#4caf50', '#ff5722'],
                ],
            ],
        ];
    }
}
