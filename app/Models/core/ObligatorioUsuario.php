<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

use Validator;

class ObligatorioUsuario extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.obligatorio_usuario';

   	protected $primaryKey = 'codigo_obligatorio_usuario';

   	public static function validate($user, $fase) {
    	$response = new \stdClass();
      $user = Usuario::find($user);

   		$fields = ObligatorioUsuario::where('codigo_fase', '=', $fase)->get();
   		
   		$rules = [];
		foreach ($fields as $field) {  
   			$rules[$field->nombre_obligatorio_usuario] = 'required'; 			
   		}

		$validator = Validator::make($user->toArray(), $rules);
        if ($validator->passes()) {
     		$response->success = true;
			return $response;
        }
        
        $response->errors = $validator->errors();
        $response->success = false;
		return $response;
   	}
}
