<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penghuni extends Model
{
    protected $table = 'penghuni';
    protected $primaryKey = 'id_penghuni';
    public $timestamps = false;

    protected $fillable = [
        'nama_lengkap',
        'jenis_kelamin',
        'asal_daerah',
        'no_hp',
        'tgl_masuk',
        'id_role',
        'id_kamar'
    ];

    protected $casts = [
        'tgl_masuk' => 'date',
    ];

    public function role()
    {
        return $this->belongsTo(Role::class, 'id_role', 'id_role');
    }

    public function kamar()
    {
        return $this->belongsTo(Kamar::class, 'id_kamar', 'id_kamar');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

}


