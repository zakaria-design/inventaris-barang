<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class History extends Model
{
    use HasFactory;

    // Karena nama tabel Anda 'historys' (bukan bentuk jamak standar 'histories')
    protected $table = 'historys'; 

    protected $fillable = [
        'activity',
        'executor',
    ];
}
