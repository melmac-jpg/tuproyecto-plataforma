<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Validator, TuProyecto, DB, Input, Auth;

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
		$query->select('discucion.codigo_discucion', 'discucion.texto_discucion', 'discucion.codigo_usuario', 'usuario.nickname_usuario', 'usuario.imagen_usuario', DB::raw("(CASE usuario.tipo_usuario WHEN ".Usuario::typeUser('person')." THEN nombre_usuario || ' ' || COALESCE(persona.primer_apellido_persona, '') || ' ' || COALESCE(persona.segundo_apellido_persona, '') ELSE nombre_usuario END) as nombre_usuario"), 'discucion.contador_comentarios_discucion','discucion.contador_like');
		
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
   	public static function buildDiscussion($post)
   	{
		$object = new \stdClass();
		$object->id_discucion = $post->codigo_discucion;
		$object->codigo_discucion = TuProyecto::encryptSrcParams([$post->codigo_discucion]);
		$object->codigo_usuario = $post->codigo_usuario;
		$object->texto_discucion = $post->texto_discucion;

		$object->nombre_usuario = $post->nombre_usuario;
		$object->imagen_usuario = $post->imagen_usuario;
		$object->nickname_usuario = $post->nickname_usuario;
		$object->fecha_discusion = $post->fecha_discusion;

		$object->contador_comentarios_discucion = $post->contador_comentarios_discucion;
		$object->contador_like = $post->contador_like;
		$object->owner = Auth::user()->codigo_usuario == $post->codigo_usuario ? true : false;

		$object->url_profile = $post->usuario->getProfileUrl();

		$object->srcparams = TuProyecto::encryptSrcParams([$post->codigo_discucion, Recurso::getResource('discusion.gestion')]);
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
