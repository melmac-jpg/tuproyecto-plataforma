<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Models;

class Pais extends Eloquent {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.pais';

   	protected $primaryKey = 'codigo_pais';
}
