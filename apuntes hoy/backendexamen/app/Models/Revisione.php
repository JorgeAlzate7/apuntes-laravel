<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Revisione extends Model
{
    use HasFactory;

    protected $fillable = [
    'codigo',
    'aceite',
    'filtro',
    'frenos',
    'coche_id'
    ];

    public function coche()
    {
        return $this->belongsTo(Coche::class);
    }

}
