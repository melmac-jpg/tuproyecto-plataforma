<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RespuestaEncuesta extends Model
{
    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'core.respuesta_encuesta';

   	protected $primaryKey = 'codigo_respuesta_encuesta';
    
    public $timestamps = false;
}
