<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Validator, TuProyecto, DB, Input, Auth, URL;

class Discusion extends Model
{
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.discucion';

	protected $primaryKey = 'codigo_discucion';

	public $timestamps = false;

   	protected $fillable = ['texto_discucion'];

    public function isValid($data)
    {
        $rules = array(
            'texto_discucion' => 'required|string'
        );

     	$validator = Validator::make($data, $rules);
        if ($validator->passes()) {
     		return true;
        }
        $this->errors = $validator->errors();
        return false;
    }


   	public static function getDataDiscussion($discussion)
   	{
   		$query = Discusion::query();
		$query->select('discucion.codigo_discucion', 'discucion.texto_discucion', 'discucion.codigo_usuario', 'usuario.nickname_usuario', 'usuario.imagen_usuario', DB::raw("(CASE usuario.tipo_usuario WHEN ".Usuario::typeUser('person')." THEN nombre_usuario || ' ' || COALESCE(persona.primer_apellido_persona, '') || ' ' || COALESCE(persona.segundo_apellido_persona, '') ELSE nombre_usuario END) as nombre_usuario"), 'discucion.contador_comentarios_discucion','discucion.contador_like', "codigo_contenido", "codigo_asesoria", "codigo_convocatoria", "codigo_producto", "codigo_curso",
			DB::raw('(CASE  WHEN codigo_contenido IS NOT NULL THEN \'article\'
							WHEN codigo_asesoria IS NOT NULL THEN \'advice\'
							WHEN codigo_convocatoria IS NOT NULL THEN \'call\'
							WHEN discusion_usuario.codigo_usuario IS NOT NULL THEN \'user\'
							WHEN codigo_producto IS NOT NULL THEN \'product\'  
							WHEN codigo_curso IS NOT NULL THEN \'course\'  
					ELSE NULL END) as origin'));

		$query->leftJoin('core.discusion_contenido', 'discucion.codigo_discucion', '=', 'discusion_contenido.codigo_discucion');
		$query->leftJoin('core.discusion_asesoria', 'discucion.codigo_discucion', '=', 'discusion_asesoria.codigo_discucion');
		$query->leftJoin('core.discusion_convocatoria', 'discucion.codigo_discucion', '=', 'discusion_convocatoria.codigo_discucion');
		$query->leftJoin('core.discusion_usuario', 'discucion.codigo_discucion', '=', 'discusion_usuario.codigo_discucion');
		$query->leftJoin('core.discucion_producto', 'discucion.codigo_discucion', '=', 'discucion_producto.codigo_discucion');
		$query->leftJoin('aprende.discucion_curso', 'discucion.codigo_discucion', '=', 'discucion_curso.codigo_discucion');

		// User Discussion
		$query->join('seguridad.usuario', 'discucion.codigo_usuario', '=', 'usuario.codigo_usuario');
		$query->leftJoin('core.persona', 'usuario.codigo_usuario', '=', 'persona.codigo_usuario');
		$query->join('param.discucion_institucion', function($join) {
       		$join->on('discucion.codigo_discucion', '=', 'discucion_institucion.codigo_discucion')
				->where('discucion_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
				->where('discucion_institucion.codigo_estado', '=', Estado::getState('active'));
      	});
		$query->where('discucion.codigo_discucion', '=', $discussion);
		$query->where('discucion_institucion.codigo_estado', '=', Estado::getState('active'));
		return $query->first();
   	}

	/**
	* Build Discussion.
	*/
   	public static function buildDiscussion($discussion)
   	{
		$object = new \stdClass();
		$object->id_discucion = $discussion->codigo_discucion;
		$object->codigo_discucion = TuProyecto::encryptSrcParams([$discussion->codigo_discucion]);
		$object->codigo_usuario = $discussion->codigo_usuario;
		$object->texto_discucion = $discussion->texto_discucion;

		$object->nombre_usuario = $discussion->nombre_usuario;
		$object->imagen_usuario = $discussion->imagen_usuario;
		$object->nickname_usuario = $discussion->nickname_usuario;
		$object->fecha_discusion = $discussion->fecha_discusion;

		$object->contador_comentarios_discucion = $discussion->contador_comentarios_discucion;
		$object->contador_like = $discussion->contador_like;
		$object->owner = Auth::user()->codigo_usuario == $discussion->codigo_usuario ? true : false;

		$object->url_profile = $discussion->usuario->getProfileUrl();

		$dataOrigin = new \stdClass();
		switch ($discussion->origin) {
		    case 'advice':
		    	$advice = Asesoria::find($discussion->codigo_asesoria);
	   			$dataOrigin->nombre_origen = 'Mentoria';
	   			$dataOrigin->texto_origen = $advice->descripcion_asesoria;
	   			$dataOrigin->url_origen = URL::route('mentoria.preguntas.show', ['preguntas' => sprintf("%s-%s", 'pregunta', $advice->codigo_asesoria)], false);
	    	break;

		    case 'article':
			    $article = Contenido::select('contenido.*','url_contenido', 'url_tipo_contenido', 'correo_electronico', 'nombre_usuario', 'contenido_institucion.codigo_institucion as institucion')
	   			->where('contenido.codigo_contenido', $discussion->codigo_contenido )
				->join('core.contenido_institucion', function($join) {
	       			$join->on('contenido.codigo_contenido', '=', 'contenido_institucion.codigo_contenido')
						->where('contenido_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
						->where('contenido_institucion.codigo_estado', '=', Estado::getState('active'));
		      	})
		      	->join('param.tipo_contenido_insti', function($join) {
	            	$join->on('contenido_institucion.codigo_tipo_cont_institucion', '=', 'tipo_contenido_insti.codigo_tipo_cont_institucion')
		                ->where('tipo_contenido_insti.codigo_institucion', '=', RegistroSesion::getInstitution())
		                ->where('tipo_contenido_insti.codigo_estado', '=', Estado::getState('active'));
	        	})
	        	->join('core.tipo_contenido', 'tipo_contenido_insti.codigo_tipo_contenido', '=', 'tipo_contenido.codigo_tipo_contenido')
	        	->join('seguridad.usuario', 'contenido.codigo_usuario', '=', 'usuario.codigo_usuario')
				->first();

	   			$dataOrigin->nombre_origen = 'Artículos';
	   			$dataOrigin->titulo_origen = $article->nombre_contenido;
	   			$dataOrigin->texto_origen = $article->resumen_contenido;
	   			$dataOrigin->url_origen = URL::route('blog.categoria.articulo', ['category' => $article->url_tipo_contenido, 'article' => $article->url_contenido], false);

	    	break;

	    	case 'call':
			    $call = Convocatoria::find($discussion->codigo_convocatoria);
			    $dataOrigin->nombre_origen = 'Convocatoria';
			    $dataOrigin->titulo_origen = $call->nombre_convocatoria;
	   			$dataOrigin->texto_origen = $call->resumen_convocatoria;
	   			$dataOrigin->url_origen = URL::route('convocatoria.convocatoria', ['convocatoria' => $call->url_convocatoria], false);
	    	break;
		   
		    case 'user':
			    $object->origin = Usuario::find($discussion->codigo_usuario);
	    	break;
		    
		    case 'product':
			    $product = Producto::find($discussion->codigo_producto);
			    $dataOrigin->nombre_origen = 'Marketplace';
			    $dataOrigin->titulo_origen = $product->nombre_producto;
	   			$dataOrigin->texto_origen = $product->resumen_producto;
	   			$dataOrigin->url_origen =URL::route('marketplace.show', ['marketplace' => $product->url_producto], false);

	    	break;  
		    
		    case 'course':
	   			$course = Curso::select('curso.codigo_curso', 'nombre_curso', 'imagen_curso', 'descripcion_curso', 'url_curso', 'url_categoria_curso', 'nombre_categoria_curso')

	   			->where('curso.codigo_curso', $discussion->codigo_curso )
				->join('aprende.curso_institucion', function($join) {
	       			$join->on('curso.codigo_curso', '=', 'curso_institucion.codigo_curso')
						->where('curso_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
						->where('curso_institucion.codigo_estado', '=', Estado::getState('active'));
		      	})
	        	->join('aprende.categoria_curso', 'curso.codigo_categoria_curso', '=', 'categoria_curso.codigo_categoria_curso')
				->first();

			    $dataOrigin->nombre_origen = 'Aprende';
			    $dataOrigin->titulo_origen = $course->nombre_curso;
	   			$dataOrigin->texto_origen = $course->descripcion_curso;
	   			$dataOrigin->url_origen = URL::route('aprende.contenido', ['type' => 'cursos', 'category' => $course->url_categoria_curso, 'course' => $course->url_curso], false);
	    	break;

		    default:
					// 
			break;			
		}
		$object->origin = $dataOrigin;
		$object->srcparams = TuProyecto::encryptSrcParams([$discussion->codigo_discucion, Recurso::getResource('discusion.gestion')]);
		return $object;
   	}

   	/**
	 * Defining Relations
	*/
	public function usuario()
    {
        return $this->hasOne('App\Usuario','codigo_usuario','codigo_usuario');
    }

    public function estado()
    {
        return $this->hasOne('App\Estado','codigo_estado','codigo_estado');
    }

   	public function comentarios()
    {
        return $this->hasMany('App\ComentarioDiscusion','codigo_discucion','codigo_discucion');
    }
}
