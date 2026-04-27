<?php

namespace App\Filament\Resources\Pengumumen\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PengumumanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('judul')
                    ->required(),
                Textarea::make('isi_pengumuman')
                    ->required()
                    ->columnSpanFull(),
                DatePicker::make('tanggal_tampil')
                    ->required(),
                DatePicker::make('tanggal_berakhir'),
                Toggle::make('is_aktif')
                    ->required(),
            ]);
    }
}
