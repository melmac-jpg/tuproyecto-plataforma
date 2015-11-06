<?php

class GrupoEncuesta extends Eloquent {
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.grupo_encuesta';

	public $timestamps = false;

    public $incrementing = false;
}
