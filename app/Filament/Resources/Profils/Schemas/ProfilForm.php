<?php

namespace App\Filament\Resources\Profils\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;

class ProfilForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('judul')
                    ->label('Judul Profil')
                    ->required()
                    ->placeholder('Contoh: Visi & Misi'),

                FileUpload::make('foto')
                    ->label('Foto/Gambar Pendukung')
                    ->image()
                    ->disk('public')
                    ->directory('profil-dayah'),

                RichEditor::make('deskripsi')
                    ->label('Isi Deskripsi')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}
