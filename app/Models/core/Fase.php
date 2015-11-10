<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

class Fase extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.fase';

   	protected $primaryKey = 'codigo_fase';
}
