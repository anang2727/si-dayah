<?php

namespace App\Filament\Resources\Kelas\Schemas;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;

use Filament\Schemas\Schema;

class KelasForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
                Section::make('Informasi Kelas')
                ->schema([
                    TextInput::make('nama_kelas')
                        ->label('Nama Kelas')
                        ->required()
                        ->placeholder('Contoh: Kelas 1-A / Tahfidz B'),

                    Select::make('user_id')
                        ->label('Wali Kelas')
                        ->relationship('waliKelas', 'name') // Mengacu ke relasi di Model Kelas
                        ->searchable()
                        ->preload()
                        ->required()
                        ->helperText('Pilih Admin/Ustaz yang bertugas sebagai Wali Kelas'),
                ])->columns(2),
            ]);
    }
}
