<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Servicio extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo',
        'actividad'
    ];

    public function soldados()
    {
        return $this->belongsToMany(Soldado::class)
                    ->withPivot('fecha');
    }
}