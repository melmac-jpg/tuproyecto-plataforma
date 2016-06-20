<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    /**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.voucher';

   	protected $primaryKey = 'codigo_voucher';
	
	public $timestamps = false;
}
