<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reporte_extension extends Model
{
    protected $table = 'reportes_extension';
    use HasFactory;
    protected $fillable = [
        'crd',
        'color',
        'adjusted_promised_plotter',
        'combo',
        'perfil',
        'numero_lote_papel',
        'velocidad',
        'metro_inicial',
        'metro_final',
        'maquina'
    ];
    public function reporte(){
        return $this->belongsTo(Reportes::class,'reporte_id');
    }

}
