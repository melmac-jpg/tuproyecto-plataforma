<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Models;

use DB, Validator, Auth;


class DiagnosticoUsuario extends Model
{
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.diagnostico_usuario';

   	protected $primaryKey = 'codigo_diagnostico_usuario';

   	public $timestamps = false;

	/**
     * The attributes that are mass assignable.
     *
     * @var array
     */
	protected $fillable = [
		'codigo_diagnostico_usuario',
		'codigo_modulo_diagnostico',
		'codigo_usuario'
	];

	/**
	* Valid create content.
	*/
	public function isValid($data)
	{
		$rules = [
			'codigo_modulo_diagnostico'	=> 'required',
			'codigo_usuario'	=> 'required'
		];

		$validator = Validator::make($data, $rules);
		if ($validator->passes()) {
			return true;
		}
		$this->errors = $validator->errors();
		return false;
	}

	public static function getDiagnostics(array $filters = [])
	{

		$query = DiagnosticoUsuario::query();
		$query->select('diagnostico_usuario.*', 'modulo_diagnostico.*', 'usuario.*');
		$query->join('core.modulo_diagnostico', function ($join){
			$join->on('diagnostico_usuario.codigo_modulo_diagnostico', '=', 'modulo_diagnostico.codigo_modulo_diagnostico');
		});

		$query->join('seguridad.usuario', function($join){
			$join->on('diagnostico_usuario.codigo_usuario', '=', 'usuario.codigo_usuario');
		});

		if(Auth::user()){
			$query->where("diagnostico_usuario.codigo_usuario", Auth::user()->codigo_usuario);
		}

		$query->orderBy('diagnostico_usuario.codigo_diagnostico_usuario','desc');
		return $query->get();
	}

	public static function getDiagnostic($diagnostic_code)
	{
		$query = ModuloDiagnostico::query();
		$query->select(
			'modulo_diagnostico.codigo_modulo_diagnostico',
			'modulo_diagnostico.codigo_diagnostico',
			'modulo_diagnostico.codigo_menu_institucion'
		);
		$query->join('core.diagnostico', function ($join){
			$join->on('modulo_diagnostico.codigo_diagnostico', '=', 'diagnostico.codigo_diagnostico')
				->where('diagnostico.codigo_institucion', '=', session('institution')->codigo_institucion);
		});

		$query->join('param.menu_institucion', function($join){
			$join->on('modulo_diagnostico.codigo_menu_institucion', '=', 'menu_institucion.codigo_menu_institucion');
		});

		return $query->first();
	}

	public static function getDiagnosticsList(array $filters = [])
	{
		$query = ModuloDiagnostico::query();
		$query->select('modulo_diagnostico.codigo_modulo_diagnostico as id', DB::raw('initcap(diagnostico.nombre_diagnostico) as text'));
		$query->join('param.institucion', function ($join){
			$join->on('diagnostico.codigo_institucion', '=', 'institucion.codigo_institucion')
				->where('institucion.codigo_institucion', '=', session('institution')->codigo_institucion);
		});

		// // Filters
		// if(isset($filters['q']) && !empty($filters['q'])) {
 		// 	$query->whereRaw("nombre_evento ilike '%".$filters['q']."%'");
 		// }

		// Order
		$query->orderBy('diagnostico.codigo_diagnostico','desc');
		return $query->get();
	}

	public static function buidDiagnostic($diagnostic)
	{
		$object = new \stdClass();
		$object->codigo_modulo_diagnostico = $diagnostic->codigo_modulo_diagnostico;
		$object->codigo_diagnostico = $diagnostic->codigo_diagnostico;
		$object->codigo_menu_institucion = $diagnostic->codigo_menu_institucion;

		return $object;
	}

	public function institutions ()
	{
		return $this->hasMany('App\Models\Core\EventoInstitucion', 'codigo_evento', 'codigo_evento');
	}

	public function tags()
    {
        return $this->belongsToMany('App\Models\Core\Tag', 'core.tag_evento', 'codigo_evento', 'codigo_tag');
    }

	public function usuario()
    {
        return $this->hasOne('App\Models\Seguridad\Usuario','codigo_usuario','codigo_usuario');
    }
}
