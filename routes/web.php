<?php

use Illuminate\Support\Facades\Route;
use App\Models\Berita;

Route::get('/', function () {
    $beritas = Berita::where('status_publikasi', true)
        ->latest()
        ->take(6) // Ambil 6 berita saja untuk halaman depan
        ->get();

    return view('welcome', compact('beritas'));
});


Route::get('/berita/{slug}', function ($slug) {
    $berita = Berita::where('slug', $slug)->firstOrFail();
    return view('berita-detail', compact('berita'));
})->name('berita.show');