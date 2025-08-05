<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
    'nama_ruangan',
    'nama_pengguna',
    'keperluan',
    'mulai',
    'selesai',
    'status',
     ];
}
