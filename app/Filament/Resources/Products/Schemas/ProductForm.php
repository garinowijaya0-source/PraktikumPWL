<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Components\Group;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Checkbox;
use Filament\Support\Icons\Heroicon;
use Filament\Actions\Action;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    // Step 1: Informasi Dasar
                    Step::make('Product Info')
                        ->description('Isi Informasi Produk')
                        ->icon('heroicon-o-document-text')
                        ->schema([
                            Group::make([
                                // 1. PERBAIKAN: Ganti 'name' menjadi 'nama' agar sesuai database
                                TextInput::make('nama')
                                    ->required()
                                    ->maxLength(255),
                                    
                                TextInput::make('sku')
                                    ->required()
                                    ->unique(ignoreRecord: true), // Agar tidak error saat edit
                            ])->columns(2),

                            MarkdownEditor::make('description')
                                ->required(), // Agar tidak kena error 'description cannot be null'
                        ]),

                    // Step 2: Harga dan Stok
                    Step::make('Product Price and Stock')
                        ->description('Isi Harga & Stok')
                        ->icon('heroicon-o-currency-dollar')
                        ->schema([
                            Group::make([
                                TextInput::make('price')
                                    ->numeric()
                                    ->required()
                                    ->prefix('Rp')
                                    ->minValue(1),
                                    
                                TextInput::make('stock')
                                    ->numeric()
                                    ->required()
                                    ->minValue(0),
                            ])->columns(2),
                            
                            // 2. PERBAIKAN: Hapus MarkdownEditor kedua di sini (tadi ada double)
                        ]),

                    // Step 3: Media & Status
                    Step::make('Media & Status')
                        ->description('Upload gambar dan atur status')
                        ->icon('heroicon-o-photo')
                        ->schema([
                            FileUpload::make('image')
                                ->image() // Pastikan hanya bisa upload gambar
                                ->disk('public')
                                ->directory('products'),
                                
                            Group::make([
                                Checkbox::make('is_active')
                                    ->label('Aktifkan Produk'),
                                Checkbox::make('is_featured')
                                    ->label('Produk Unggulan'),
                            ])->columns(2),
                        ]),
                ])
                ->columnSpanFull()
                ->submitAction(
                    Action::make('save')
                        ->label('Simpan Produk')
                        ->submit('save')
                ),
            ]);
    }
}