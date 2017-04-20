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

   	protected $primaryKey = 'codigo_usuario_encuesta';

	public $timestamps = false;

	/**
	* Defining Relations
	*/

	public function usuario()
    {
        return $this->hasOne('App\Usuario','codigo_usuario','codigo_usuario');
    }
}
