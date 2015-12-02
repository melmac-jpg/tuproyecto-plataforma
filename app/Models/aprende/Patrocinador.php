<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

class Patrocinador extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'aprende.patrocinador';

   	protected $primaryKey = 'codigo_patrocinador';

}
