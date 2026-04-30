<?php

namespace App\Filament\Widgets;

use App\Models\Berita;
use App\Models\Fasilitas;
use App\Models\Pengumuman;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Berita', Berita::count())
                ->description('Berita yang sudah terbit')
                ->descriptionIcon('heroicon-m-newspaper')
                ->color('success')
                ->chart([7, 2, 10, 3, 15, 4, 17]), // Contoh data grafik sederhana

            Stat::make('Pengumuman Aktif', Pengumuman::where('is_aktif', true)->count())
                ->description('Pengumuman sedang tayang')
                ->descriptionIcon('heroicon-m-megaphone')
                ->color('warning'),

            Stat::make('Total Fasilitas', Fasilitas::count())
                ->description('Sarana & Prasarana')
                ->descriptionIcon('heroicon-m-building-office')
                ->color('info'),

            Stat::make('Pengguna Sistem', User::count())
                ->description('Admin yang terdaftar')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),
        ];
    }
}