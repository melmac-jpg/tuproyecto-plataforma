<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

use TuProyecto;

use Request, View, Response, App, Lang, Log, DB, Input, Auth, Validator;

class RegistroFase extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.registro_fase';

	public $timestamps = false;

    public $incrementing = false;

    public static function isValid($data)
    {
    	$response = new \stdClass();
        $rules = array(
            'codigo_proyecto' => 'required'
        );

     	$validator = Validator::make($data, $rules);
        if ($validator->passes()) {
			$response->success = true;
			return $response;
        }
        $response->errors = $validator->errors();
        $response->success = false;
		return $response;
    }

    public static function getProjects($codigo_convocatoria = NULL)
    {
    	$projects = [];
    	if($codigo_convocatoria){
	       	$query = Proyecto::query();
	        $query->select('codigo_proyecto as key', 'nombre_proyecto as value');
	        $query->where('codigo_estado', Estado::getState('active'));
	        $query->where('codigo_usuario', Auth::user()->codigo_usuario);
	       	$query->orderby('nombre_proyecto','asc');
	 		$projects = $query->get();
	 	}
	 	return $projects;
    }
}
