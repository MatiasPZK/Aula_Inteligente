<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Disponibilidad;
use App\Models\Reserva;
use App\Models\Profesor;

class Aula extends Model
{
    // Permitir asignación masiva en estos campos
    protected $fillable = ['nombre'];

    public function disponibilidad()
    {
        return $this->hasMany(Disponibilidad::class);
    }

    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }

    public function profesores()
    {
        return $this->hasMany(Profesor::class);
    }
}
