<?php

class ObjetivoMentoria extends Eloquent {
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'aprende.objetivo_mentoria';

	protected $primaryKey = 'codigo_objetivo_mentoria';

	public $timestamps = false;
}