<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tasca extends Model
{
    protected $table = 'tasques';

    // Añadimos categoria_id para que Laravel nos deje guardarlo
    protected $fillable = [
        'title',
        'description',
        'categoria_id'
    ];

    // Relación: Una tarea pertenece a una categoría (1:N)
    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }
}
