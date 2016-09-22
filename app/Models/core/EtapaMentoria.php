<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EtapaMentoria extends Model
{
    /**
	* The database table used by the model.
	*
	* @var string
	*/
	protected $table = 'core.etapa_mentoria';

	public $incrementing = false;

	public $timestamps = false;
	
	/**
	* Defining Relations
	*/
	public function estapaproyecto()
    {
        return $this->hasOne('App\EtapaProyecto','codigo_etapa_proyecto','codigo_etapa_proyecto');
    }
}
