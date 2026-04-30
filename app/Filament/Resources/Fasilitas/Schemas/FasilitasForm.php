<?php

namespace App\Filament\Resources\Fasilitas\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Guava\IconPicker\Forms\Components\IconPicker;

class FasilitasForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_fasilitas')
                    ->required(),
                Textarea::make('deskripsi')
                    ->columnSpanFull(),
                IconPicker::make('foto')
                    ->label('Pilih Icon Fasilitas')
                    ->sets(['heroicons', 'fontawesome-solid'])
                    ->iconsSearchResults()       // With tooltip
                    ->iconsSearchResults(false)
                    ->columns([
                        'default' => 1,
                        'lg' => 3,
                        '2xl' => 5,
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
