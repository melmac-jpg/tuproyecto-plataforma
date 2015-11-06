<?php

class Comentario extends Eloquent {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.comentario';

	protected $primaryKey = 'codigo_comentario';

	public $timestamps = false;

   	/**
	 * Defining Relations
	*/
	public function usuario()
    {
        return $this->hasOne('Usuario','codigo_usuario','codigo_usuario');
    }
}
