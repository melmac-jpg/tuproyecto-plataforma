<?php

class RegistroFaseUsuario extends Eloquent {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.registro_fase_usuario';

	public $timestamps = false;

    public $incrementing = false;
}
