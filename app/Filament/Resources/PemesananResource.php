<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PemesananResource\Pages;
use App\Models\Pemesanan;
use App\Models\Meja;
use App\Models\Menu;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;

class PemesananResource extends Resource
{
    protected static ?string $model = Pemesanan::class;

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema([
                Select::make('meja_id')
                    ->label('Pilih Meja')
                    ->options(Meja::where('status', 'tersedia')->pluck('nomor_meja', 'id'))
                    ->required(),
                Select::make('menu_id')
                    ->label('Pilih Menu')
                    ->options(Menu::all()->pluck('nama_menu', 'id'))
                    ->required(),
                TextInput::make('jumlah')
                    ->label('Jumlah')
                    ->numeric()
                    ->required(),
                TextInput::make('total_harga')
                    ->label('Total Harga')
                    ->numeric()
                    ->required()
                    ->default(fn ($get) => Menu::find($get('menu_id'))->harga * $get('jumlah')),
                Textarea::make('catatan')->label('Catatan')->nullable(),
            ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                TextColumn::make('meja.nomor_meja')->label('Meja'),
                TextColumn::make('menu.nama_menu')->label('Menu'),
                TextColumn::make('jumlah')->label('Jumlah'),
                TextColumn::make('total_harga')->label('Total Harga')->money('IDR', true),
                TextColumn::make('status_pesanan')->label('Status'),
            ])
            ->filters([
                //
            ]);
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
            'index' => Pages\ListPemesanan::route('/'),
            'create' => Pages\CreatePemesanan::route('/create'),
            'edit' => Pages\EditPemesanan::route('/{record}/edit'),
        ];
    }
}
