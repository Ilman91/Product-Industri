<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pengguna extends Model
{
    use HasFactory;
    protected $fillable = ['id','name'];
    public $timestamps = true;

    public function telepon()
    {
        return $this->hasOne(Telepon::class);
    }
}
