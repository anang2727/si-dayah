<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Santri extends Model
{
    protected $table = 'santri';
    protected $fillable = ['kelas_id', 'nama_lengkap', 'nisn', 'jenis_kelamin', 'foto', 'alamat','nama_wali',      // Tambahan
    'no_hp_wali','no_hp_santri',];

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }
}
