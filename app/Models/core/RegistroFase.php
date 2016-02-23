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

    public static function getParticipants(Convocatoria $program)
    {
        $participants = [];
        $query = Fase::query();
        
        $query->select('proyecto.codigo_proyecto', 'url_proyecto', 'nombre_proyecto', 'imagen_proyecto', 'nombre_usuario', 'primer_apellido_usuario', 'segundo_apellido_usuario', 'nombre_clase_emprendimiento', DB::raw('trim(lower(nickname_usuario)) as nickname_usuario'));

        $query->join('core.registro_fase', 'fase.codigo_fase', '=', 'registro_fase.codigo_fase');
        $query->join('core.convocatoria', 'fase.codigo_convocatoria', '=', 'convocatoria.codigo_convocatoria');
        $query->join('core.proyecto', 'registro_fase.codigo_proyecto', '=', 'proyecto.codigo_proyecto');
        $query->join('core.clase_emprendimiento', 'proyecto.codigo_clase_emprendimiento', '=', 'clase_emprendimiento.codigo_clase_emprendimiento');
        $query->join('seguridad.usuario', 'registro_fase.codigo_usuario', '=', 'usuario.codigo_usuario');

        $query->join('core.convocatoria_institucion', function($join) {
            $join->on('convocatoria.codigo_convocatoria', '=', 'convocatoria_institucion.codigo_convocatoria')
                ->where('convocatoria_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
                ->where('convocatoria_institucion.codigo_estado', '=', Estado::getState('active'));
        });

        if(Auth::check()) {    
            $query-> where('registro_fase.codigo_usuario', '!=', Auth::user()->codigo_usuario);
        }
        
        $query-> where('convocatoria.codigo_convocatoria', $program->codigo_convocatoria);
        $query-> where('convocatoria.codigo_estado', Estado::getState('active'));
        $query->orderBy('usuario.codigo_usuario','asc');

        // Get total posts
        $total_entries = $query->get()->count();

        // Get posts
        $data = $query->skip(Input::get('offset'))->take(Input::get('limit'))->get();

        if(count($data) > 0) {
            foreach ($data as $participant) {
                $participants[] = RegistroFase::buildParticipant($participant);
            }
        }

        $response = new \stdClass();
        $response->total_entries = $total_entries;
        $response->items = $participants;
        return $response;
    }

    /**
    * Build ParticipantProgram.
    */
    public static function buildParticipant($partcipant)
    {
        $object = new \stdClass();
        $object->codigo_proyecto = TuProyecto::encryptSrcParams([$partcipant->codigo_fase]);
        $object->imagen_proyecto = $partcipant->imagen_proyecto;
        $object->nombre_proyecto = $partcipant->nombre_proyecto;
        $object->url_proyecto = $partcipant->url_proyecto;
        $object->nombre_clase_emprendimiento = $partcipant->nombre_clase_emprendimiento;
        
        $object->nickname_usuario = $partcipant->nickname_usuario;
        return $object;
    }
}
