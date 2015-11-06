<?php

class MQUsuario extends Eloquent {

    protected $connection = 'mysql';
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'USUARIO';

   	protected $primaryKey = 'CODIGO_USUARIO';
}
