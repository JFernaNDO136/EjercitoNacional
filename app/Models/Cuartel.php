<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cuartel extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo',
        'nombre',
        'ubicacion'
    ];

    public function soldados()
    {
        return $this->hasMany(Soldado::class);
    }

    public function companias()
    {
        return $this->belongsToMany(Compania::class);
    }
}