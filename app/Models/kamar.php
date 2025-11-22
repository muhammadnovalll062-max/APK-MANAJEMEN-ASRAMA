<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    protected $table = 'kamar';
    protected $primaryKey = 'id_kamar';

    protected $fillable = [
        'nama_kamar',
        'capacity'
    ];

    public function penghuni()
    {
        return $this->hasMany(Penghuni::class, 'id_kamar', 'id_kamar', );
    }

    public function filled()
    {
        return $this->penghuni()->count();
    }

    public function isFull()
    {
        return $this->filled() >= $this->capacity;
    }



}

