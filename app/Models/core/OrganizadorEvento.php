<?php

class OrganizadorEvento extends Eloquent {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.organizador_evento';

	public $incrementing = false;

   	public $timestamps = false;

 	/**
	 * Defining Relations
	 */
	public function organizador()
    {
        return $this->hasOne('Patrocinador','codigo_patrocinador','codigo_patrocinador');
    }
}
