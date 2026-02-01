<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;
    protected $table = 'plan';

    protected $fillable = [
        'concatenate',
        'deporte',
        'program',
        'style',
        'po',
        'fam',
        'comentarios',
        'fill',
        'type',
        'ud',
        'color1',
        'comment_reprogramation',
        'adjusted_promised_plotter',
        'status',
        'adjusted_wk',
        'promised_wk',
        'crd',
        'adjusted_promised_sublimated',
        'line',
        'wk',
        'cantidad_piezas',
        'ogac',
        'combo',
        'promised_date_plotter',
        'promised_date_sublimated',
        'customer_season',
        'priority_adh_plotter',
    ];

    public function getRoleAttribute()
    {
        return $this->attributes['Rol'];
    }

}
