<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Siswa;

class Kelas extends Model
{
    protected $fillable = ['nama', 'keterangan'];

    public function siswa()
    {
        return $this->hasMany(Siswa::class);
    }
}
