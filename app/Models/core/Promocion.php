<?php

namespace App\Models\core;

use Illuminate\Database\Eloquent\Model;

class Promocion extends Model
{
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.promocion';

	protected $primaryKey = 'codigo_promocion';

	public $timestamps = false;
}
