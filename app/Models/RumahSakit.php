<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RumahSakit extends Model
{
    use HasFactory;
    protected $table = 'rumah_sakits';
    protected $fillable = ['nama','alamat','email','telepon'];

    public function pasien()
    {
        return $this->hasMany(Pasien::class, 'rumah_sakit_id');
    }
}

