<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActaNacimiento extends Model
{
    protected $table = 'acta_nacimiento';

    protected $primaryKey = 'id_acta';

    public $timestamps = false;
}
