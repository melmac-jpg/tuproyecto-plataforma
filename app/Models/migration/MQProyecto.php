<?php

class MQProyecto extends Eloquent {

    protected $connection = 'mysql';
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'PROYECTO';

   	protected $primaryKey = 'CODIGO_PROYECTO';
}
