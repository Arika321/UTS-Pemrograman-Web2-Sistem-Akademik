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

    public function getRouteKeyName()
    {
        return 'id_jurusan';
    }

    public function mahasiswa()
    {
        return $this->hasMany(Mahasiswa::class, 'id_jurusan');
    }
}