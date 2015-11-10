<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

use Validator;

class ObligatorioGrupo extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.obligatorio_grupo';

   	protected $primaryKey = 'codigo_obligatorio_grupo';

   	public static function validate($team, $fase) {
    	$response = new \stdClass();
        $team = Grupo::find($team);
        
        $fields = ObligatorioGrupo::where('codigo_fase', '=', $fase)->get();
   		
   		$rules = [];
		foreach ($fields as $field) {  
   			$rules[$field->nombre_obligatorio_grupo] = 'required'; 			
   		}

		$validator = Validator::make($team->toArray(), $rules);
        if ($validator->passes()) {
     		$response->success = true;
			return $response;
        }
        
        $response->errors = $validator->errors();
        $response->success = false;
		return $response;
   	}
}
