<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class OpcionPreguntaEncuesta extends Model
{
    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'core.opcion_encuesta';

   	protected $primaryKey = 'codigo_opcion_encuesta';
    
    public $timestamps = false;
}
