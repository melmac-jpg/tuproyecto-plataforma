<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Models;

class AsesoriaProyecto extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.asesoria_proyecto';

	public $timestamps = false;

	public $incrementing = false;
}
