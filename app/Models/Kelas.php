<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    //
    protected $fillable = ['nama_kelas', 'user_id'];

    public function waliKelas()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function santri()
    {
        return $this->hasMany(Santri::class);
    }
}
