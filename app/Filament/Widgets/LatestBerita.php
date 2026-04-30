<?php

namespace App\Filament\Widgets;

use App\Models\Berita;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestBerita extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Berita & Artikel Terbaru';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Berita::query()->latest()->limit(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('judul')
                    ->label('Judul Berita')
                    ->searchable(),

                Tables\Columns\IconColumn::make('status_publikasi')
                    ->label('Status')
                    ->boolean(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Input')
                    ->dateTime('d M Y H:i'),
            ]);
            // Bagian ->actions() sudah dihapus agar tidak ada tombol apapun
    }
}