<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'categorias';

    // Campos que permitimos guardar masivamente
    protected $fillable = ['name'];

    // Relación: Una categoría tiene muchas tareas (1:N)
    public function tasques()
    {
        return $this->hasMany(Tasca::class);
    }
}
