<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class WishlistProducto extends Model
{
    /**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.wishlist_producto';

	public $incrementing = false;

	public $timestamps = false;
}
