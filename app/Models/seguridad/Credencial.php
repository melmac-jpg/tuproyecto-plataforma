<?php

class Credencial extends Eloquent {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'seguridad.credencial';

   	protected $primaryKey = 'codigo_credencial';

	public $timestamps = false;
}
