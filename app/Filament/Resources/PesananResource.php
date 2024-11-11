<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PesananResource\Pages;
use App\Models\Pesanan;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Filament\Forms;
use Filament\Tables;

class PesananResource extends Resource
{
    protected static ?string $model = Pesanan::class;

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema([
                Select::make('meja_id')
                    ->relationship('meja', 'nomor_meja')
                    ->required(),
                DatePicker::make('tanggal_pesanan')->required(),
                TextInput::make('total_harga')->numeric()->required(),
                Select::make('status_pesanan')
                    ->options([
                        'pending' => 'Pending',
                        'selesai' => 'Selesai',
                    ])->required(),
            ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                TextColumn::make('meja.nomor_meja')->label('Meja'),
                TextColumn::make('tanggal_pesanan')->date(),
                TextColumn::make('total_harga')->money('IDR', true),
                TextColumn::make('status_pesanan')->label('Status'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Action::make('Export PDF')
                    ->action('exportPdf')
                    ->label('Unduh PDF'),
            ]);
    }

    public static function exportPdf()
    {
        $pesanan = Pesanan::all();
        
        $pdf = Pdf::loadView('pdf.pesanan', compact('pesanan'));
        return $pdf->download('daftar_pesanan.pdf');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPesanans::route('/'),
            'create' => Pages\CreatePesanan::route('/create'),
            'edit' => Pages\EditPesanan::route('/{record}/edit'),
        ];
    }
}
