<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keuangan extends Model
{
    //
    protected $table = 'keuangan';
    protected $fillable = ['santri_id', 'tipe', 'kategori', 'nominal', 'tanggal', 'keterangan', 'bukti_transaksi'];

    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }
}
