<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

class RegistroFaseUsuario extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.registro_fase_usuario';

	public $timestamps = false;

    public $incrementing = false;

}
