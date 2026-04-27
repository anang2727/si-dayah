<?php

namespace App\Filament\Resources\Keuangans\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class KeuanganForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('santri_id')
                    ->numeric(),
                Select::make('tipe')
                    ->options(['Masuk' => 'Masuk', 'Keluar' => 'Keluar'])
                    ->required(),
                TextInput::make('kategori')
                    ->required(),
                TextInput::make('nominal')
                    ->required()
                    ->numeric(),
                DatePicker::make('tanggal')
                    ->required(),
                Textarea::make('keterangan')
                    ->columnSpanFull(),
                TextInput::make('bukti_transaksi'),
            ]);
    }
}
