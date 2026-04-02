<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Persona extends Model
{
    protected $table = 'persona';

    protected $primaryKey = 'id_persona';

    public $timestamps = false;

    protected $fillable =[
        'id_tipo_dni',
        'dni',
        'primer_nombre',
        'segundo_nombre',
        'primer_apellido',
        'segundo_apellido',
        'fecha_nacimiento',
        'id_sexo',
        'id_estado_civil',
        'id_nacionalidad',
        'id_estado',
        'id_lugar_geografico'
    ];

    /* relacion */
    public function tipo_dni(): belongsTo
    {
        return $this->belongsTo(Tipodni::class, 'id_tipodni', 'id_tipodni');
    }
    public function sexo(): belongsTo
    {
        return $this->belongsTo(Sexo::class, 'id_sexo', 'id_sexo');
    }
    public function estado_civil(): belongsTo
    {
        return $this->belongsTo(Estadocivil::class, 'id_estado_civil', 'id_estado_civil');
    }
    public function nacionalidad(): belongsTo
    {
        return $this->belongsTo(Nacionalidad::class, 'id_nacionalidad', 'id_nacionalidad');
    }
    public function estado(): belongsTo
    {
        return $this->belongsTo(Estado::class, 'id_estado', 'id_estado');
    }
    public function lugargeografico(): belongsTo
    {
        return $this->belongsTo(Lugargeografico::class, 'id_lugar_geografico', 'id_lugar_geografico');
    }
}
