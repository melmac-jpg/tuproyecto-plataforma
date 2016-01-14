<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Validator;

class Compra extends Model
{
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.compra';

	protected $primaryKey = 'codigo_compra';

	public $timestamps = false;

   	/**
	* Valid create purchase.
	*/
   	public function isValid($data)
    {
        $rules = array(
        	'codigo_producto' => 'required',
            'unidades' => 'required|integer',
       	);

     	$validator = Validator::make($data, $rules);
        if ($validator->passes()) {
     		return true;
        }
        $this->errors = $validator->errors();
        return false;
    }
}
