<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MenuResource\Pages;
use App\Models\Menu;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Resources\Resource;
use Filament\Forms;
use Filament\Tables;

class MenuResource extends Resource
{
    protected static ?string $model = Menu::class;

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema([
                TextInput::make('nama_menu')->required(),
                Select::make('kategori')
                    ->options([
                        'makanan' => 'Makanan',
                        'minuman' => 'Minuman',
                    ])->required(),
                TextInput::make('harga')->numeric()->required(),
                Textarea::make('deskripsi')->nullable(),
                FileUpload::make('gambar')
                    ->disk('public') // Simpan di storage publik
                    ->directory('images/menu') // Direktori penyimpanan
                    ->image() // Validasi untuk hanya menerima file gambar
                    ->nullable(),
            ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                ImageColumn::make('gambar')
                    ->label('Gambar')
                    ->disk('public')
                    ->height(50),
                TextColumn::make('nama_menu')->label('Nama Menu'),
                TextColumn::make('kategori')->label('Kategori'),
                TextColumn::make('harga')->label('Harga')->money('IDR', true),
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
            'index' => Pages\ListMenus::route('/'),
            'create' => Pages\CreateMenu::route('/create'),
            'edit' => Pages\EditMenu::route('/{record}/edit'),
        ];
    }
}
