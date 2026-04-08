<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $fillable = [
        'court_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'harga',
        'status',
    ];

    public function court()
    {
        return $this->belongsTo(Court::class);
    }
}
