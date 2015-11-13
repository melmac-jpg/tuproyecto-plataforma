<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

class UsuarioEncuesta extends Model {
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.usuario_encuesta';

	public $incrementing = false;

	public $timestamps = false;
}
