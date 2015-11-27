<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use TuProyecto;

use Validator, DB;

class ComentarioDiscusion extends Model
{
   	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.comentario_discucion';

	protected $primaryKey = 'codigo_comentario_discucion';

	public $timestamps = false;

	protected $fillable = ['texto_comentario_discucion'];

    public static function getCommentDiscussion($class) {
	    switch ($class):
	        case 'father': return 1;
	        case 'child': return 2;
	        default: return 'Not class identified';
	    endswitch;
    }

	public function isValid($data)
    {
        $rules = array(
            'texto_comentario_discucion' => 'required|string|words:1,200'
        );

     	$validator = Validator::make($data, $rules);
        if ($validator->passes()) {
     		return true;
        }
        $this->errors = $validator->errors();
        return false;
    }

	public static function getComment($codigo_discusion, $codigo_comentario)
   	{
   		$query = ComentarioDiscusion::query();
   		$query ->select('discucion.codigo_discucion','discucion.texto_discucion','discucion.contador_comentarios_discucion','comentario_discucion.codigo_comentario_discucion','comentario_discucion.texto_comentario_discucion', 'comentario_discucion.clase_comentario_discucion','comentario_discucion.fecha_comentario_discucion', 'comentario_discucion.hora_comentario_discucion', 'comentario_discucion.like_respuesta_comentario','comentario_discucion.contador_respuesta_comentario', DB::raw("(COALESCE(usuario.nombre_usuario, '') || ' ' || COALESCE(usuario.primer_apellido_usuario, '')) as nombre_usuario"), 'usuario.imagen_usuario', 'usuario.nickname_usuario');
   		$query ->join('core.discucion', 'comentario_discucion.codigo_discucion', '=', 'discucion.codigo_discucion');
		$query ->join('seguridad.usuario', 'comentario_discucion.codigo_usuario', '=', 'usuario.codigo_usuario');
		$query ->where('comentario_discucion.codigo_estado', Estado::getState('active'));
		$query ->where('comentario_discucion.codigo_discucion', $codigo_discusion);
		$query ->where('comentario_discucion.codigo_comentario_discucion', $codigo_comentario);
		return $query->first();
   	}

	/**
	 * Build comment.
	 */
   	public static function buildComment($comment)
   	{
		$object = new \stdClass();
		$object->codigo_discucion = $comment->codigo_discucion;
		$object->codigo_comentario_discucion = $comment->codigo_comentario_discucion;
		$object->texto_comentario_discucion = $comment->texto_comentario_discucion;
		$object->time_ago = TuProyecto::timeAgo($comment->fecha_comentario_discucion, $comment->hora_comentario_discucion);
		$object->nombre_usuario = $comment->nombre_usuario;
		$object->imagen_usuario = $comment->imagen_usuario;
		$object->nickname_usuario = $comment->nickname_usuario;
		$object->contador_respuesta_comentario = $comment->contador_respuesta_comentario;
		$object->like_respuesta_comentario = $comment->like_respuesta_comentario;

		// Secure srcparams
		// $object->srcparams = TuProyecto::encryptSrcParams([$comment->codigo_comentario, Recurso::getResource('muro.comentario')]);
		return $object;
   	}

}
