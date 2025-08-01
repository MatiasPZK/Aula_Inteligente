<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Aula;

class Disponibilidad extends Model
{
    public function aula()
    {
        return $this->belongsTo(Aula::class);
    }
}
