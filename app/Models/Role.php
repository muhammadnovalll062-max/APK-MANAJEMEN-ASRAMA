<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'roles';
    protected $primaryKey = 'id_role';

    protected $fillable = [
        'nama_role'
    ];

    public function penghuni()
    {
        return $this->hasMany(Penghuni::class, 'id_role', 'id_role');
    }

    // protected $primaryKey = 'id_role';

    public function users()
    {
        return $this->hasMany(User::class, 'id_role', 'id_role');
    }
}
