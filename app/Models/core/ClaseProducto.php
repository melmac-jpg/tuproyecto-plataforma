<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

class ClaseProducto extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.clase_producto';

   	protected $primaryKey = 'codigo_clase_producto';

   	public $timestamps = false;

   	public static function getClassProduct($class) {
    	switch ($class) :
		    case 'product': return 1;
		    case 'reward': return 2;
			default: return 'Not class product identified';
		endswitch;
    }
}
