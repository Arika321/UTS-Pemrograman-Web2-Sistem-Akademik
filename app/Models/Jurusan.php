<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    protected $table = 'jurusan';
    protected $primaryKey = 'id_jurusan';

    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nama_jurusan',
        'akreditasi'
    ];

    // 🔥 FIX ROUTE BINDING
    public function getRouteKeyName()
    {
        return 'id_jurusan';
    }

    // RELASI
    public function mahasiswa()
    {
        return $this->hasMany(Mahasiswa::class, 'id_jurusan');
    }

    public function matakuliah()
    {
        return $this->hasMany(Matakuliah::class, 'id_jurusan');
    }
}