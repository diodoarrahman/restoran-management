<?php

namespace App\Filament\Resources\PesananResource\Pages;

use App\Filament\Resources\PesananResource;
use App\Models\Pesanan;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Pages\Actions\Action;
use Filament\Resources\Pages\ListRecords;

class ListPesanans extends ListRecords
{
    protected static string $resource = PesananResource::class;

    protected function getActions(): array
    {
        return [
            Action::make('Export PDF')
                ->action('exportPdf')
                ->label('Unduh PDF')
                ->color('primary'),
        ];
    }

    public function exportPdf()
    {
        $pesanan = Pesanan::all();

        $pdf = Pdf::loadView('pdf.pesanan', compact('pesanan'));
        return response()->streamDownload(
            fn () => print($pdf->output()),
            'daftar_pesanan.pdf'
        );
    }
}
