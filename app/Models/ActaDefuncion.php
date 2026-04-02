<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActaDefuncion extends Model
{
   protected $table = 'acta_defuncion';
   protected $primaryKey = 'id_acta';
   public $timestamp = false;
}
