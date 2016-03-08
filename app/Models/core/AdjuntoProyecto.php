<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

use Input, Validator;

use TuProyecto, Auth;

use App\Estado, App\Proyecto;

class AdjuntoProyecto extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.adjunto_proyecto';

	public $timestamps = false;

	public $incrementing = false;

	protected $fillable = ['codigo_proyecto', 'codigo_documento'];

	public function isValid($data)
    {
        $rules = array(
            'codigo_proyecto' => 'required',
            'codigo_documento' => 'required'
        );

     	$validator = Validator::make($data, $rules);
        if ($validator->passes()) {
     		return true;
        }
        $this->errors = $validator->errors();
        return false;
    }

	public static function getAttachedProject()
   	{
   		$attachedProject = [];
		$query = AdjuntoProyecto::query();
		$query->select('adjunto_proyecto.codigo_adjunto','codigo_tipo_adjunto','direccion_adjunto','nombre_adjunto','adjunto_proyecto.codigo_proyecto', 'privacidad_contenido.codigo_privacidad_contenido', 'privacidad_contenido.nombre_privacidad_contenido', 'documento.codigo_documento', 'documento.nombre_documento', 'proyecto.codigo_usuario');
    	$query->join('core.adjunto', 'adjunto_proyecto.codigo_adjunto', '=', 'adjunto.codigo_adjunto');
    	$query->join('param.documento', 'adjunto_proyecto.codigo_documento', '=', 'documento.codigo_documento');
    	$query->join('core.privacidad_contenido', 'adjunto_proyecto.codigo_privacidad_contenido', '=', 'privacidad_contenido.codigo_privacidad_contenido');
    	$query->join('core.proyecto', 'adjunto_proyecto.codigo_proyecto', '=', 'proyecto.codigo_proyecto');
		$query->where('adjunto_proyecto.codigo_estado', '=', Estado::getState('active'));
		

		// Decrypt src-params
		list($codigo_proyecto) = TuProyecto::decryptSrcParams(Input::get('codigo_proyecto'));
		if(!$codigo_proyecto || !is_numeric($codigo_proyecto)) {
			App::abort(403);
		}
		$project = Proyecto::find($codigo_proyecto);
		if(!$project instanceof Proyecto) {
            App::abort(404);
		}

 		$query->where('adjunto_proyecto.codigo_proyecto', '=',$project->codigo_proyecto);
		if( !Auth::check() || ( Auth::check() && !in_array(Auth::user()->codigo_usuario, $project->getAllowedUsers()))) {
 			$query->where('adjunto_proyecto.codigo_privacidad_contenido', '=', PrivacidadContenido::getPrivacy('public'));
 		}

		$query->orderBy('adjunto_proyecto.codigo_proyecto','desc');
        // Get posts
		$data = $query->get();

		if(count($data) > 0) {
			foreach ($data as $attached) {
				$attachedProject[] = AdjuntoProyecto::buildAttached($attached);
			}
		}
   		return $attachedProject;
   	}

   	/**
	 * Build Attached Project.
	 */
   	public static function buildAttached($attached)
   	{
		$object = new \stdClass();
		$object->uuid = TuProyecto::encryptSrcParams([$attached->codigo_adjunto]);
		$object->codigo_tipo_adjunto = $attached->codigo_tipo_adjunto;
		$object->codigo_privacidad_contenido = $attached->codigo_privacidad_contenido;
		$object->label_privacidad_contenido = $attached->nombre_privacidad_contenido;
		$object->codigo_documento = $attached->codigo_documento;
		$object->label_documento = $attached->nombre_documento;
		$object->direccion_adjunto = $attached->direccion_adjunto;
		$object->name = $attached->nombre_adjunto;

		$object->owner = (Auth::check() && Auth::user()->codigo_usuario == $attached->codigo_usuario) ? true : false;

		return $object;
   	}

   	public static function getDataAttached($attached, $project)
   	{
   		$query = AdjuntoProyecto::query();
		$query->select('adjunto_proyecto.codigo_adjunto','codigo_tipo_adjunto','direccion_adjunto','nombre_adjunto','codigo_proyecto', 'privacidad_contenido.codigo_privacidad_contenido', 'privacidad_contenido.nombre_privacidad_contenido', 'documento.codigo_documento', 'documento.nombre_documento');
    	$query->join('core.adjunto', 'adjunto_proyecto.codigo_adjunto', '=', 'adjunto.codigo_adjunto');
    	$query->join('param.documento', 'adjunto_proyecto.codigo_documento', '=', 'documento.codigo_documento');
    	$query->join('core.privacidad_contenido', 'adjunto_proyecto.codigo_privacidad_contenido', '=', 'privacidad_contenido.codigo_privacidad_contenido');
		$query->where('adjunto_proyecto.codigo_estado', '=', Estado::getState('active'));
		$query->where('adjunto_proyecto.codigo_proyecto', '=', $project);
		$query->where('adjunto.codigo_adjunto', '=', $attached);
 		return $query->first();
   	}
}
