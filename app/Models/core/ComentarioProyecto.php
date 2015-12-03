<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Models;

use Validator, DB, URL, Lang;

use TuProyecto, SendEmail;

use App\Estado, App\Institucion, App\Recurso, App\Comentario;

class ComentarioProyecto extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.comentario_proyecto';

   	public $incrementing = false;

	public $timestamps = false;

   	protected $fillable = array('codigo_comentario', 'codigo_proyecto', 'codigo_estado');

	public function isValid($data)
	{
		$rules = array(
			'codigo_proyecto' => 'required|regex:[^[0-9]*$]|numeric',
			'texto_comentario' => 'required',
		);

		$validator = Validator::make($data, $rules);
		if ($validator->passes()) {
			return true;
		}
		$this->errors = $validator->errors();
		return false;
	}

	public static function getComment($codigo_proyecto, $codigo_comentario)
   	{
   		$query = ComentarioProyecto::query()
   			->select('core.comentario_proyecto.codigo_proyecto','core.comentario_proyecto.codigo_comentario','core.comentario.texto_comentario','core.comentario.fecha_comentario','core.comentario.hora_comentario','core.comentario.contador_like','seguridad.usuario.imagen_usuario','seguridad.usuario.nombre_usuario','seguridad.usuario.nickname_usuario','param.institucion.nombre_institucion','seguridad.usuario.codigo_institucion')
   			->join('core.comentario', 'comentario_proyecto.codigo_comentario', '=', 'comentario.codigo_comentario')
			->join('seguridad.usuario', 'comentario.codigo_usuario', '=', 'usuario.codigo_usuario')
			->join('param.institucion', 'usuario.codigo_institucion', '=', 'institucion.codigo_institucion')
			->where('core.comentario_proyecto.codigo_estado', Estado::getState('active'))
			->where('comentario_proyecto.codigo_proyecto', $codigo_proyecto)
			->where('comentario_proyecto.codigo_comentario', $codigo_comentario);
		return $query->first();
   	}


   /**
   * Project comments.
   */

   	public static function buildComment($comment)
   	{

		$object = new \stdClass();
		$object->codigo_proyecto = $comment->codigo_proyecto;
		$object->codigo_comentario = $comment->codigo_comentario;
		$object->texto_comentario = $comment->texto_comentario;
		$object->fecha_comentario = $comment->fecha_comentario;
		
		$object->time_ago = TuProyecto::timeAgo($comment->fecha_comentario, $comment->hora_comentario);

		$object->imagen_usuario = $comment->imagen_usuario;
		$object->nombre_usuario = $comment->nombre_usuario;
		$object->nickname_usuario = $comment->nickname_usuario;
		$object->contador_like = $comment->contador_like;
		$object->nombre_institucion = $comment->nombre_institucion;
		$object->background_body = Institucion::color($comment->codigo_institucion);
		// Secure srcparams
		$object->srcparams = TuProyecto::encryptSrcParams([$comment->codigo_comentario, Recurso::getResource('proyectos.comentario')]);
		return $object;
   	}

   	/**
	 * Defining Relations
	*/
	public function usuario()
    {
        return $this->hasOne('App\Usuario','codigo_usuario','codigo_usuario');
    }

    public function comentarios()
    {
        return $this->hasMany('App\ComentarioProyecto','codigo_proyecto','codigo_proyecto');
    }


    /**
	 * Job Queue notification mail.
	 */
   	public function notification($job, $data)
   	{

		$project = Proyecto::find($data['codigo_proyecto']);
		if(!$project instanceof Proyecto) {
			throw new Exception("Proyecto not found");
		}

		$commentproject = ComentarioProyecto::where('codigo_proyecto', $project->codigo_proyecto)->where('codigo_comentario', $data['codigo_comentario'])->first();

		if(!$commentproject instanceof ComentarioProyecto) {
			throw new Exception("ComentarioProyecto not found");
		}

		$comment = Comentario::find($commentproject->codigo_comentario);
		if(!$comment instanceof Comentario) {
			throw new Exception("Comentario not found");
		}

		$participants = ComentarioProyecto::select(DB::raw('DISTINCT(comentario.codigo_usuario) as codigo_usuario'), 'nombre_usuario', 'codigo_institucion', 'correo_electronico')
			->join('core.comentario', 'comentario_proyecto.codigo_comentario', '=', 'comentario.codigo_comentario')
   			->join('seguridad.usuario', 'seguridad.usuario.codigo_usuario', '=', 'comentario.codigo_usuario')
			->where('comentario_proyecto.codigo_proyecto', $commentproject->codigo_proyecto)
   			->whereNotIn('comentario.codigo_usuario', [$comment->codigo_usuario, $project->codigo_usuario])
			->get();

		// Mail notification
		$data = array();
		$data['_template'] = 'emails.project.notification';
		// Data Template
		$data['owner'] = false;
		$data['comment'] = $comment->texto_comentario;
		$data['_url_user_action'] = URL::route('usuario.nickname', array('nickname' => $comment->usuario->nickname_usuario), false);
		$data['url_proyecto'] = URL::route('proyecto.proyecto', array($project->url_proyecto), false);
		$data['_name_user_action'] = $comment->usuario->nickname_usuario;

		foreach ($participants as $partaker) {
			$data['_subject'] = Lang::get('project.mail.comment.subject', array('user' => $comment->usuario->getName(), 'owner' => $project->usuario->getName()));
			$data['_to'] = $partaker->correo_electronico;
			$data['_to_name'] = $partaker->nombre_usuario;
			$data['_institution'] = $partaker->codigo_institucion;
			// Send Mail Notification
			SendEmail::notification($data);
		}

		if($comment->codigo_usuario != $project->codigo_usuario) {
			// Send Mail Owner post project
			$data['owner'] = true;
			$data['_subject'] = Lang::get('project.mail.comment.subject.owner', array('user' => $comment->usuario->getName()));
			$data['_to'] = $project->usuario->correo_electronico;
			$data['_to_name'] = $project->usuario->getName();
			$data['_institution'] = $project->usuario->codigo_institucion;

			SendEmail::notification($data);
		}
		// Delete Job
		$job->delete();
	}
   

}
