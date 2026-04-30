<?php

use Illuminate\Support\Facades\Route;
use App\Models\Berita;
use App\Models\Pengumuman;
use Carbon\Carbon;
use App\Models\Profil;
use App\Models\Fasilitas;

Route::get('/', function () {
    $beritas = Berita::where('status_publikasi', true)
        ->latest()
        ->take(6) // Ambil 6 berita saja untuk halaman depan
        ->get();

    $pengumumans = Pengumuman::where('is_aktif', true)
        ->whereDate('tanggal_tampil', '<=', Carbon::now())
        ->whereDate('tanggal_berakhir', '>=', Carbon::now())
        ->orderBy('tanggal_tampil', 'desc')
        ->get();

    $profil = Profil::first();
    $fasilitas = Fasilitas::all();

    return view('welcome', compact('beritas','pengumumans', 'profil', 'fasilitas'));
});


Route::get('/berita/{slug}', function ($slug) {
    $berita = Berita::where('slug', $slug)->firstOrFail();
    return view('berita-detail', compact('berita'));
})->name('berita.show');
