<?php

namespace App\Filament\Resources\beritas\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Illuminate\Support\Str;
use App\Filament\Resources\Customers\Schemas\CustomerForm;

class BeritaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Konten Utama')
                    ->description('Masukkan detail berita di sini')
                    ->schema([
                        TextInput::make('judul')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(
                                fn(string $operation, $state, callable $set) =>
                                $operation === 'create' ? $set('slug', Str::slug($state)) : null
                            ),

                        TextInput::make('slug')
                            ->required()
                            ->unique(table: 'berita', ignoreRecord: true)
                            ->dehydrated(),

                        RichEditor::make('isi')
                            ->required()
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Media & Status')
                    ->schema([
                        FileUpload::make('foto')
                            ->image()
                            ->directory('berita-images')
                            ->disk('public'),

                        Toggle::make('status_publikasi')
                            ->label('Publikasikan Berita')
                            ->helperText('Jika aktif, berita akan muncul di halaman depan')
                            ->default(false),
                    ])
                    ->columns(2),
            ]);
    }
}
