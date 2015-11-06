<?php

class UsuarioEncuesta extends Eloquent {
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.usuario_encuesta';

	public $incrementing = false;

	public $timestamps = false;
}
