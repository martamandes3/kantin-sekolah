<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengguna extends Model
{
    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';
    protected $fillable = ['nama', 'login', 'password', 'peran'];
    protected $hidden = ['password'];

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'id_pengguna');
    }
}
