<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use TuProyecto, Custom\Terpel, Custom\Ecopetrol;

use Input, Auth;

use App\Models;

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

	public static function getAttachedAnswer()
   	{
		// Decrypt src-params
		list($codigo_encuesta) = TuProyecto::decryptSrcParams(Input::get('codigo_encuesta'));
		if(!$codigo_encuesta || !is_numeric($codigo_encuesta)) {
			App::abort(403);
		}
		$survey = Encuesta::find($codigo_encuesta);
		if(!$survey instanceof Encuesta) {
			abort(404);
		}

		if(Input::has('codigo_usuario')) {
			list($codigo_usuario) = TuProyecto::decryptSrcParams(Input::get('codigo_usuario'));
			if(!$codigo_usuario || !is_numeric($codigo_usuario)) {
				abort(403);
			}
			$user = Usuario::findOrfail($codigo_usuario);

		}else{
			// Response fundacionterpel
			if(in_array($survey->codigo_encuesta, [Terpel::$siente, Terpel::$imagina, Terpel::$haz, Terpel::$comparte])) {
				// Terpel siente, imagina, haz, comparte
				$user = Terpel::entity();
			}

			// Response ecopetrol
			if(in_array($survey->codigo_encuesta, [Ecopetrol::$formulario_32, Ecopetrol::$formulario_33, Ecopetrol::$formulario_34, Ecopetrol::$formulario_37, Ecopetrol::$formulario_38, Ecopetrol::$formulario_39, Ecopetrol::$formulario_40, Ecopetrol::$formulario_41, Ecopetrol::$formulario_42, Ecopetrol::$formulario_43, Ecopetrol::$formulario_44, Ecopetrol::$formulario_45])) {
				// Ecopetrol nacional, regional, innovacion
				$user = Ecopetrol::entity($survey);
			}
		}

   		$attachedAnswer = [];
		if(Auth::check() || (isset($user) && $user instanceof Usuario)) {
			$query = AdjuntoRespuestaEncuesta::query();
			$query->select('adjunto.codigo_adjunto', 'direccion_adjunto', 'nombre_adjunto');
	    	$query->join('core.adjunto', 'adjunto_respuesta_encuesta.codigo_adjunto', '=', 'adjunto.codigo_adjunto');
	    	$query->join('core.respuesta_encuesta', 'adjunto_respuesta_encuesta.codigo_respuesta_encuesta', '=', 'respuesta_encuesta.codigo_respuesta_encuesta');
	    	$query->join('core.pregunta_encuesta', 'respuesta_encuesta.codigo_pregunta_encuesta', '=', 'pregunta_encuesta.codigo_pregunta_encuesta');

			$query->where('pregunta_encuesta.codigo_encuesta', '=', $survey->codigo_encuesta);
			$query->where('respuesta_encuesta.codigo_pregunta_encuesta', '=', Input::get('codigo_pregunta_encuesta'));
			$query->where('adjunto_respuesta_encuesta.codigo_estado', '=', Estado::getState('active'));
	 		$query->where('respuesta_encuesta.codigo_usuario', '=', (isset($user) && $user instanceof Usuario) ? $user->codigo_usuario : Auth::user()->codigo_usuario);

			$query->orderBy('adjunto_respuesta_encuesta.codigo_adjunto','desc');
	        // Get posts
			$data = $query->get();

			if(count($data) > 0) {
				foreach ($data as $attached) {
					$attachedAnswer[] = self::buildAttached($attached);
				}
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
		$object->name = $attached->direccion_adjunto;
		$object->direccion_adjunto = $attached->direccion_adjunto;
		return $object;
   	}
}
