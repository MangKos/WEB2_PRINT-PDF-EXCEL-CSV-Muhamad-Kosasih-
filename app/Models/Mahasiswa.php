<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';
    public $timestamps = true;

    protected $fillable = [
        'nama',
        'email',
        'role',
    ];

}
