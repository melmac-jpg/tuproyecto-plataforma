<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

use TuProyecto;

use Validator, URL, Lang, SendEmail, DB;

class ComentarioContenido extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.comentario_contenido';

   	public $incrementing = false;

	public $timestamps = false;

   	protected $fillable = array('codigo_comentario', 'codigo_contenido', 'codigo_estado');

	public function isValid($data)
	{
		$rules = array(
			'texto_comentario' => 'required'
		);

		$validator = Validator::make($data, $rules);
		if ($validator->passes()) {
			return true;
		}
		$this->errors = $validator->errors();
		return false;
	}

	public static function getComment($codigo_contenido, $codigo_comentario)
   	{
   		$query = ComentarioContenido::query()
   			->select('core.comentario_contenido.codigo_contenido','core.comentario_contenido.codigo_comentario','core.comentario.texto_comentario','core.comentario.fecha_comentario','core.comentario.hora_comentario','core.comentario.contador_like', 'usuario.imagen_usuario', 'usuario.nickname_usuario', 'comentario.codigo_usuario',
				DB::raw("(CASE usuario.tipo_usuario WHEN ".Usuario::typeUser('person')." THEN nombre_usuario || ' ' || COALESCE(persona.primer_apellido_persona, '') || ' ' || COALESCE(persona.segundo_apellido_persona, '') ELSE nombre_usuario END) as nombre_usuario")
   			)
   			->join('core.comentario', 'comentario_contenido.codigo_comentario', '=', 'comentario.codigo_comentario')
			->join('seguridad.usuario', 'comentario.codigo_usuario', '=', 'usuario.codigo_usuario')
			->leftJoin('core.persona', 'usuario.codigo_usuario', '=', 'persona.codigo_usuario')
			->where('core.comentario_contenido.codigo_estado', Estado::getState('active'))
			->where('comentario_contenido.codigo_contenido', $codigo_contenido)
			->where('comentario_contenido.codigo_comentario', $codigo_comentario);
		return $query->first();
   	}


   /**
   * Article comments.
   */

   	public static function buildComment(ComentarioContenido $comment)
   	{
		$object = new \stdClass();
		$object->codigo_contenido = $comment->codigo_contenido;
		$object->codigo_comentario = $comment->codigo_comentario;
		$object->texto_comentario = $comment->texto_comentario;
		$object->fecha_comentario = $comment->fecha_comentario;
		$object->time_ago = TuProyecto::timeAgo($comment->fecha_comentario, $comment->hora_comentario);
		$object->imagen_usuario = $comment->imagen_usuario;
		$object->nombre_usuario = $comment->nombre_usuario;
		$object->nickname_usuario = $comment->nickname_usuario;
		$object->contador_like = $comment->contador_like;

		$object->url_profile = $comment->usuario->getProfileUrl();

		// Secure srcparams
		$object->srcparams = TuProyecto::encryptSrcParams([$comment->codigo_comentario, Recurso::getResource('blog.comentario')]);
		return $object;
   	}

   	/**
	 * Defining Relations
	*/
	public function usuario()
    {
        return $this->hasOne('App\Usuario', 'codigo_usuario', 'codigo_usuario');
    }

    public function comentarios()
    {
        return $this->hasMany('App\ComentarioContenido','codigo_contenido','codigo_contenido');
    }

    /**
	 * Job Queue notification mail.
	 */
   	public function notification($job, $data)
   	{

		$article = Contenido::find($data['codigo_contenido']);
		if(!$article instanceof Contenido) {
			throw new Exception("Article not found");
		}
		$category = TipoContenido::find($article->codigo_tipo_contenido);
		if(!$category instanceof TipoContenido) {
            App::abort(404);
		}

		$commentarticle = ComentarioContenido::where('codigo_contenido', $article->codigo_contenido)->where('codigo_comentario', $data['codigo_comentario'])->first();

		if(!$commentarticle instanceof ComentarioContenido) {
			throw new Exception("ComentarioContenido not found");
		}

		$comment = Comentario::find($commentarticle->codigo_comentario);
		if(!$comment instanceof Comentario) {
			throw new Exception("Comentario not found");
		}
		// Mail notification
		$data = array();
		$data['_template'] = 'emails.blog.notification';
		// Data Template
		$data['comment'] = $comment->texto_comentario;
		$data['_url_user_action'] = URL::route('usuario.nickname', ['nickname' => $comment->usuario->nickname_usuario], false);
		$data['url_contenido'] = URL::route('blog.categoria.articulo', ['category'=>$category->url_tipo_contenido, 'article'=>$article->url_contenido], false);
		$data['_name_user_action'] = $comment->usuario->nickname_usuario;

		$data['_subject'] = Lang::get('blog.mail.comment.subject', array('user' => $comment->usuario->nombre_usuario));
		$data['_to'] = $article->usuario->correo_electronico;
		$data['_to_name'] = $article->usuario->nombre_usuario;
		$data['_institution'] = $article->usuario->codigo_institucion;

		SendEmail::notification($data);
		// Delete Job
		$job->delete();
	}
   

}
