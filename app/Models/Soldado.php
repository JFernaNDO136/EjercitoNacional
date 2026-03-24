<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Soldado extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo',
        'nombre',
        'apellidos',
        'grado',
        'cuerpo_id',
        'compania_id',
        'cuartel_id'
    ];

    public function cuerpo()
    {
        return $this->belongsTo(Cuerpo::class);
    }

    public function compania()
    {
        return $this->belongsTo(Compania::class);
    }

    public function cuartel()
    {
        return $this->belongsTo(Cuartel::class);
    }

    public function servicios()
    {
        return $this->belongsToMany(Servicio::class)
                    ->withPivot('fecha');
    }
}