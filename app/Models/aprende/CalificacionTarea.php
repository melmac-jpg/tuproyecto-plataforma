<?php

class CalificacionTarea extends Eloquent {
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'aprende.calificacion_tarea';

	protected $primaryKey = 'codigo_calificacion_tarea';

	public $timestamps = false;

}