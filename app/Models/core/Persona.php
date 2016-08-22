<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use TuProyecto;

use Validator, Input;

class Persona extends Model
{
    /**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.persona';

   	protected $primaryKey = 'codigo_persona';

   	public $timestamps = false;

   	protected $fillable = ['primer_apellido_persona','segundo_apellido_persona','genero_persona','estado_civil_persona'];

	public function isValid($data)
	{
		$rules = [
			'primer_apellido_persona' => 'required|max:250'
		];

		$validator = Validator::make($data, $rules);
		if ($validator->passes()) {
			return true;
		}
		$this->errors = $validator->errors();
		return false;
	}

	public static function getMentorsList()
   	{
   		$mentors = [];
		$query = Persona::query();
		$query->select('persona.codigo_persona', 'persona.codigo_usuario', 'usuario.experiencia_usuario','persona.forma_ayuda_mentoria', 'nombre_ciudad', 'nombre_pais','nombre_especialidad','imagen_usuario', 'nickname_usuario', 'nombre_usuario');
		
		// User Mentor
		$query->join('seguridad.usuario', 'persona.codigo_usuario', '=', 'usuario.codigo_usuario');
		$query->join('core.especialidad', 'persona.codigo_especialidad', '=', 'especialidad.codigo_especialidad');
		$query->join('seguridad.rol_usuario', 'persona.codigo_usuario', '=', 'rol_usuario.user_id');

		// City / Country
		$query->leftjoin('core.ciudad', 'usuario.codigo_ciudad', '=', 'ciudad.codigo_ciudad');
		$query->leftjoin('core.pais', 'ciudad.codigo_pais', '=', 'pais.codigo_pais');

		$query-> where('rol_usuario.role_id', Rol::getRole('mentor'));
		$query-> where('rol_usuario.codigo_institucion', RegistroSesion::getInstitution());

		// Filters
		if(Input::has('city')) {
	 		$query->where('usuario.codigo_ciudad', Input::get('city'));
 		}

 		if(Input::has('specialty')) {

 			$specialty = Input::get('specialty');

 			$query->where(function($query) use ($specialty) {
	         	$query->where('persona.codigo_especialidad', '=', $specialty);
	            $query->orWhere(function($query) use($specialty){
                	$query->whereIn('persona.codigo_usuario', function($query) use($specialty){
					    $query->select('especialidad_usuario.codigo_usuario')
						    ->from(with(new EspecialidadUsuario)->getTable())
						    ->whereRaw('especialidad_usuario.codigo_usuario = persona.codigo_usuario')
						    ->where('especialidad_usuario.codigo_especialidad', $specialty)
						    ->where('especialidad_usuario.codigo_estado', Estado::getState('active'));
					})->get();
	            });
            });
    	}

   		$query->orderBy('persona.codigo_persona','desc');

		// Get total posts
		$total_entries = $query->get()->count();

		// Get posts
		$data = $query->skip(Input::get('offset'))->take(Input::get('limit'))->get();

		if(count($data) > 0) {
			foreach ($data as $mentor) {
				$mentors[] = Persona::buildMentor($mentor);
			}
		}

		$response = new \stdClass();
		$response->total_entries = $total_entries;
		$response->items = $mentors;
   		return $response;
   	}

	/**
	* Build Mentor.
	*/
   	public static function buildMentor($post)
   	{
		$object = new \stdClass();
		$object->codigo_persona = TuProyecto::encryptSrcParams([$post->codigo_persona]);
		$object->codigo_usuario = $post->codigo_usuario;
		$object->experiencia_usuario = $post->experiencia_usuario;
		$object->forma_ayuda_mentoria = $post->forma_ayuda_mentoria;
		$object->nombre_especialidad = $post->nombre_especialidad;

		$object->imagen_usuario = $post->imagen_usuario;
		$object->nickname_usuario = $post->nickname_usuario;
		$object->nombre_usuario = $post->nombre_usuario;
		$object->url_profile = $post->usuario->getProfileUrl();

		$object->nombre_ciudad = $post->nombre_ciudad;
		$object->nombre_pais = $post->nombre_pais;

		// specialties
		$object->specialties = $post->usuario->specialties()->get()->take(3);

		return $object;
   	}

   	/**
	 * Defining Relations
	*/
	public function usuario()
    {
        return $this->hasOne('App\Usuario','codigo_usuario','codigo_usuario');
    }

}
