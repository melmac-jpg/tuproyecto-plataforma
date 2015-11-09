<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Models;

class AdjuntoProducto extends Eloquent {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.adjunto_producto';

	public $timestamps = false;

	public $incrementing = false;
}
