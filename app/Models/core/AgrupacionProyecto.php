<?php

namespace App\Models\core;

use Illuminate\Database\Eloquent\Model;

class AgrupacionProyecto extends Model
{
    /**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.agrupacion_proyecto';

	public $incrementing = false;

	public $timestamps = false;
}
