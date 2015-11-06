<?php

class MQMiembrosinstitucion extends Eloquent {

    protected $connection = 'mysql';
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'miembros_institucion';

   	protected $primaryKey = 'id';
}
