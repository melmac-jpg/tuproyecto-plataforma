<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

class Grupo extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.grupo';

   	protected $primaryKey = 'codigo_grupo';
}
