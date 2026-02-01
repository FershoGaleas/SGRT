<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Categorias;

class Reportes extends Model
{
    use HasFactory;
    protected $fillable = [
        'tiempo_inicial',
        'tiempo_final',
        'deporte',
        'estilo',
        'po',
        'cantidad_piezas',
        'categoria_id',
        'comentarios',
        'revisador',
        'duracion_minutos',
        'user_id',
        'completado',
        'bi_horario'
    ];
    public function categoria()
    {
        return $this->belongsTo(Categorias::class);
    }
    public function extension(){
        return $this->hasOne(Reporte_extension::class, 'reporte_id');
    }

}
