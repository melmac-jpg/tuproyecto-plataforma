<?php

class RegistroFaseGrupo extends Eloquent {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.registro_fase_grupo';

	public $timestamps = false;

    public $incrementing = false;

    public static function isValid($data)
    {
    	$response = new stdClass();
        $rules = array(
            'codigo_grupo' => 'required'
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

    public static function getTeams($codigo_convocatoria = NULL)
    {
    	$teams = [];
    	if($codigo_convocatoria){
	       	$query = Grupo::query();
	        $query->select('codigo_grupo as key', 'nombre_grupo as value');
	        $query->where('grupo.codigo_estado', Estado::getState('active'));
	        $query->where('grupo.codigo_usuario', Auth::user()->codigo_usuario);
	       	$query->orderby('nombre_grupo','asc');
	 		$teams = $query->get();
	 	}
	 	return $teams;
    }
}
