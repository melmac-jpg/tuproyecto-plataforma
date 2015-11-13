<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

class ProyectoEncuesta extends Model {
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.proyecto_encuesta';

	public $timestamps = false;

    public $incrementing = false;
}
