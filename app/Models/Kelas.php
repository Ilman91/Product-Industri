<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $fillable = ['id','namakelas'];
    public $timestamps = true;

    public function murid()
    {
        return $this->hasMany(Murid::class);
    }
}
