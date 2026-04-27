<?php

namespace App\Filament\Resources\Santris\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SantriForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Biodata Santri')
                    ->schema([
                        FileUpload::make('foto')
                            ->image()
                            ->directory('foto-santri')
                            ->avatar()
                            ->visibility('public')
                            ->disk('public')
                            ->imageEditor()
                            ->columnSpanFull(),
                        TextInput::make('nama_lengkap')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('nisn')
                            ->label('NISN/ID')
                            ->unique(ignoreRecord: true),
                        Select::make('jenis_kelamin')
                            ->options([
                                'L' => 'Laki-laki',
                                'P' => 'Perempuan',
                            ])->required(),
                        Select::make('kelas_id')
                            ->relationship('kelas', 'nama_kelas')
                            ->required()
                            ->searchable()
                            ->preload(),
                        TextInput::make('alamat')
                            ->columnSpanFull(),
                        TextInput::make('nama_wali')
                            ->label('Nama Wali'),

                        TextInput::make('no_hp_wali')
                            ->label('No. HP Wali')
                            ->tel(),

                        TextInput::make('no_hp_santri')
                            ->label('No. HP Santri')
                            ->tel(),
                    ])->columns(2)
            ]);
    }
}
