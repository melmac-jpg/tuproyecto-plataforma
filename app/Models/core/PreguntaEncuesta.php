<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PreguntaEncuesta extends Model
{
    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'core.pregunta_encuesta';

   	protected $primaryKey = 'codigo_pregunta_encuesta';
    
    public $timestamps = false;
}
