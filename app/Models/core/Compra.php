<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.compra';

	protected $primaryKey = 'codigo_compra';

	public $timestamps = false;
}
