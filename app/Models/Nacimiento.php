<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Nacimiento extends Model
{
    protected $table = 'acta_nacimiento';

    protected $primaryKey = 'id_acta';

    public $timestamps = false;

    protected $fillable = [
        'id_lugar_ocurrencia',
        'id_nino',
        'id_padre',
        'id_madre',
        'id_declarante'
    ];
    /* relacion */
    public function lugarocurrencia(): belongsTo
    {
        return $this->belongsTo(Lugarocurrencia::class, 'id_lugar_ocurrencia', 'id_lugar');
    }
    public function personaNino(): belongsTo
    {
        return $this->belongsTo(Persona::class, 'id_nino', 'id_persona');
    }
    public function personaPadre(): belongsTo
    {
        return $this->belongsTo(Persona::class, 'id_padre', 'id_persona');
    }
    public function personaMadre(): belongsTo
    {
        return $this->belongsTo(Persona::class, 'id_madre', 'id_persona');
    }
    public function personaDeclarante(): belongsTo
    {
        return $this->belongsTo(Persona::class, 'id_declarante', 'id_persona');
    }
}
