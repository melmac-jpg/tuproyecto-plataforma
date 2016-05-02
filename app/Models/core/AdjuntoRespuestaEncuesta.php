<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use TuProyecto;

use Input;

class AdjuntoRespuestaEncuesta extends Model
{
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.adjunto_respuesta_encuesta';

	public $timestamps = false;

	public $incrementing = false;

	// protected $fillable = ['codigo_usuario', 'codigo_documento'];

	public static function getAttachedAnswer()
   	{
		// Decrypt src-params
		list($codigo_encuesta) = TuProyecto::decryptSrcParams(Input::get('codigo_encuesta'));
		if(!$codigo_encuesta || !is_numeric($codigo_encuesta)) {
			App::abort(403);
		}

		// list($codigo_usuario) = TuProyecto::decryptSrcParams(Input::get('codigo_usuario'));
		// if(!$codigo_usuario || !is_numeric($codigo_usuario)) {
		// 	App::abort(403);
		// }
		// $user = Usuario::find($codigo_usuario);
		// if(!$user instanceof Usuario) {
  //           App::abort(404);
		// }

   		$attachedAnswer = [];
		$query = AdjuntoRespuestaEncuesta::query();
		$query->select('adjunto.codigo_adjunto', 'direccion_adjunto', 'nombre_adjunto');
    	$query->join('core.adjunto', 'adjunto_respuesta_encuesta.codigo_adjunto', '=', 'adjunto.codigo_adjunto');
  //   	$query->join('param.documento', 'adjunto_usuario.codigo_documento', '=', 'documento.codigo_documento');
  //   	$query->join('core.privacidad_contenido', 'adjunto_usuario.codigo_privacidad_contenido', '=', 'privacidad_contenido.codigo_privacidad_contenido');
  //   	$query->join('seguridad.usuario', 'adjunto_usuario.codigo_usuario', '=', 'usuario.codigo_usuario');
  //   	$query->leftJoin('core.entidad', 'usuario.codigo_usuario', '=', 'entidad.codigo_usuario');
		$query->where('adjunto_respuesta_encuesta.codigo_estado', '=', Estado::getState('active'));

 	// 	$query->where('adjunto_usuario.codigo_usuario', '=', $user->codigo_usuario);

 	// 	if( !Auth::check() || ( Auth::check() && !in_array(Auth::user()->codigo_usuario, $user->getAllowedUsers()))) {
 	// 		$query->where('adjunto_usuario.codigo_privacidad_contenido', '=', PrivacidadContenido::getPrivacy('public'));
 	// 	}

		$query->orderBy('adjunto_respuesta_encuesta.codigo_adjunto','desc');
        // Get posts
		$data = $query->get();

		if(count($data) > 0) {
			foreach ($data as $attached) {
				$attachedAnswer[] = self::buildAttached($attached);
			}
		}
   		return $attachedAnswer;
   	}

   	/**
	 * Build Attached User.
	 */
   	public static function buildAttached($attached)
   	{
		$object = new \stdClass();
		$object->uuid = TuProyecto::encryptSrcParams([$attached->codigo_adjunto]);
		$object->direccion_adjunto = $attached->direccion_adjunto;
		return $object;
   	}
}
