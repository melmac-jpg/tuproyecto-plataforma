<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Models;

use scssc;

use Config, Request, DB;

class Institucion extends Model {
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'param.institucion';

	protected $primaryKey = 'codigo_institucion';

	public static function getInstitutionHost()
	{
		if (strpos(Request::getHost(), 'redemprendedoresbavaria') !== false) {
			return 'redemprendedoresbavaria';
  		}elseif (strpos(Request::getHost(), 'andidelfuturo') !== false) {
			return 'andifuturo';
  		}elseif (strpos(Request::getHost(), 'emprendedoreslafayette') !== false) {
			return 'hilandoempresa';
  		}elseif (strpos(Request::getHost(), 'rnai') !== false) {
			return 'rnai';
  		}elseif (strpos(Request::getHost(), 'inversionangel') !== false) {
			return 'rnai';
  		}elseif (strpos(Request::getHost(), 'seissabana') !== false) {
			return 'unisabana';
		}
		return 'tuproyecto';
	}

	public static function getDomainIntegrateHost()
	{
		if (strpos(Request::getHost(), 'redemprendedoresbavaria') !== false) {
			return 'redemprendedoresbavaria.net';
  		}elseif (strpos(Request::getHost(), 'andidelfuturo') !== false) {
			return 'andidelfuturo.com';
  		}elseif (strpos(Request::getHost(), 'emprendedoreslafayette') !== false) {
			return 'emprendedoreslafayette.com';
  		}
		return 'tuproyecto.com';
	}

	public static function getInstitutionSlug($slug)
	{
		return Institucion::where('slug_institucion', '=', $slug)->first();
	}

	public static function getLandingData(Institucion $institution)
	{
		$chanels = CanalRegistro::getChanels();
		$modules = VisibilidadInstitucion::getInstitutionModules();
		$parameters = ParametroModulo::getParametersLanding();
		$parameters_institution = ParametroInstitucion::getParametersLanding();

		foreach ($modules as $module) {
			if(!$module->bloque_texto_modulo) {
				switch ($module->name) {
					case 'cifras':
						$stadistics = MetricaInstitucion::getStadistics();
						break;
					case 'proyectos':
						$projects = Proyecto::getLastProjects($institution->codigo_institucion, $institution->privacidad_institucion);
						break;
					case 'beneficios':
						$advantage = Beneficio::getAdvantage();
						break;
					case 'aliados':
						$partners = Aliado::getPartners();
						break;
					case 'blog':
						$articles = Contenido::getLastArticles(true);
						break;
					case 'calendario':
						$events = Evento::getEvents(4);
						break;
				}
			}
		}

		return array(
    			'institution' => $institution,
    			'chanels' => $chanels,
    			'modules' => $modules,
    			'parameters' => $parameters,
    			'parameters_institution' => $parameters_institution,
    			'stadistics' => isset($stadistics) ? $stadistics :[],
    			'projects' => isset($projects) ? $projects :[],
    			'articles' => isset($articles) ? $articles :[],
    			'partners' => isset($partners) ? $partners :[],
    			'advantage' => isset($advantage) ? $advantage :[],
    			'events' => isset($events) ? $events :[]
    		);
	}

	public static function compileStyleLanding($institution)
	{
        $scss_compiler = new scssc();
        $scss_compiler->setFormatter('scss_formatter_compressed');
        $scss_compiler->setImportPaths(base_path().'/resources/frontend/app/scss/');

		$sass_params = NULL;
		// Prepare primary colors (Default landing colors)
		$query = ParametroInstitucion::query();
		$query->select('nombre_parametro', 'valor_parametro');
		$query->join('param.parametro', 'parametro_institucion.codigo_parametro', '=', 'parametro.codigo_parametro');
		$query->where('parametro.codigo_tipo_parametro', TipoParametro::getType('color'));
		$query->where('parametro_institucion.codigo_estado', Estado::getState('active'));
		$query->where('parametro_institucion.codigo_institucion', $institution->codigo_institucion);
		$query->where('parametro.codigo_clase_parametro', ClaseParametro::getClass('landing'));
		$params = $query->get();
		foreach($params as $param) {
			$sass_params .= '$'.strtolower(trim($param->nombre_parametro)).': '.trim($param->valor_parametro).';';
		}

		// Prepare params modules
		$query = ParametroModulo::query();
		$query->select(DB::raw("lower(nombre_parametro || '_' || nombre_modulo) as nombre_parametro"), 'valor_parametro_modulo', 'codigo_tipo_parametro');
		$query->join('seguridad.modulo', 'parametro_modulo.codigo_modulo', '=', 'modulo.codigo_modulo');
		$query->join('param.parametro', 'parametro_modulo.codigo_parametro', '=', 'parametro.codigo_parametro');
		$query->where('parametro_modulo.codigo_estado', Estado::getState('active'));
		$query->where('parametro.codigo_clase_parametro', ClaseParametro::getClass('landing'));
		$query->whereNotIn('parametro.codigo_parametro', [Parametro::getParameter('imagen'), Parametro::getParameter('title'), Parametro::getParameter('text')]);
		$query->where('parametro_modulo.codigo_institucion', $institution->codigo_institucion);
   		$query->orderBy('parametro_modulo.codigo_modulo','asc');
   		$query->orderBy('parametro_modulo.codigo_parametro','asc');
		$params = $query->get();

		foreach($params as $param) {
			$sass_params .= '$'.strtolower(trim($param->nombre_parametro)).': '.trim($param->valor_parametro_modulo).';';
		}

        $string_sass = $sass_params.file_get_contents(base_path().'/resources/frontend/app/scss/institution_landing.scss');
        $string_css = $scss_compiler->compile($string_sass);
		$file = public_path().'/css/institution/'.$institution->slug_institucion.'_landing.css';
		file_put_contents($file, $string_css);
	}

	public static function compileStyle($institution)
	{
        $scss_compiler = new scssc();
        $scss_compiler->setFormatter('scss_formatter_compressed');

		$sass_params = NULL;
		$params = $institution->parametros()
			->join('param.parametro', 'parametro_institucion.codigo_parametro', '=', 'parametro.codigo_parametro')
			->where('param.parametro_institucion.codigo_estado', Estado::getState('active'))
			->where('parametro.codigo_clase_parametro', ClaseParametro::getClass('platform'))->get();
		foreach($params as $param) {
			$sass_params .= '$'.trim($param->parametro->nombre_parametro).': ';
			if(TipoParametro::getType('image_logo_header') == $param->parametro->codigo_tipo_parametro){
				$sass_params .= "'".trim($param->valor_parametro)."'";
			}else{
				$sass_params .= trim($param->valor_parametro);
			}
			$sass_params .= ';';
		}

		// Prepare style roles
		$roles = $colors = [];
		foreach (RolInstitucion::getRoles() as $rol) {
			$roles[] = $rol->codigo_rol;
			$colors[] = $rol->color_rol;
		}
		if(count($roles) > 0){
			$sass_params .= sprintf('$roles:%s;', implode(',', $roles));
			$sass_params .= sprintf('$roles-color:%s;', implode(',', $colors));
		}

        $string_sass = $sass_params.file_get_contents(base_path().'/resources/frontend/app/scss/institution.scss');
        $string_css = $scss_compiler->compile($string_sass);

		$file = public_path().'/css/institution/'.$institution->slug_institucion.'.css';
		file_put_contents($file, $string_css);
	}

	public static function getLogo($codigo_institucion)
	{
		return DB::table('param.parametro')
			->leftjoin('param.parametro_institucion', function($join) use($codigo_institucion) {
	            $join->on('param.parametro.codigo_parametro', '=', 'param.parametro_institucion.codigo_parametro')
	        		->where('param.parametro_institucion.codigo_institucion', '=', $codigo_institucion)
					->where('param.parametro_institucion.codigo_estado', '=', Estado::getState('active'));
	        })
	        ->select(DB::raw("COALESCE(valor_parametro, '".Config::get('tuproyecto.header_logo')."') AS valor_parametro"))
			->where('param.parametro.codigo_tipo_parametro', TipoParametro::getType('image_logo_header'))
			->pluck('valor_parametro');
	}

	public static function getStateValidation($codigo_institucion)
	{		
		$query = ValidacionEstadoLogin::query();	
		$query->where('codigo_institucion', $codigo_institucion);
		return $query->lists('codigo_estado');
	}

	public static function getColor($codigo_institucion)
	{
		return DB::table('param.institucion')
			->leftjoin('param.parametro_institucion', function($join) {
	            $join->on('param.institucion.codigo_institucion', '=', 'param.parametro_institucion.codigo_institucion')
	        		->where('param.parametro_institucion.codigo_parametro', '=', Parametro::getParameter('background_body'))
					->where('param.parametro_institucion.codigo_estado', '=', Estado::getState('active'));
	        })
			->select(DB::raw("COALESCE(valor_parametro, '".Config::get('tuproyecto.color')."') AS color_institucion"))
			->where('param.parametro_institucion.codigo_institucion', '=', $codigo_institucion)
		   	->pluck('color_institucion');
	}

	public static function getColors()
	{
		return DB::table('param.institucion')
			->leftjoin('param.parametro_institucion', function($join) {
	            $join->on('param.institucion.codigo_institucion', '=', 'param.parametro_institucion.codigo_institucion')
	        		->where('param.parametro_institucion.codigo_parametro', '=', Parametro::getParameter('background_body'))
					->where('param.parametro_institucion.codigo_estado', '=', Estado::getState('active'));
	        })
			->select(DB::raw("COALESCE(valor_parametro, '".Config::get('tuproyecto.color')."') AS color_institucion"), 'institucion.codigo_institucion')
		   	->lists('color_institucion', 'codigo_institucion');
	}

	public static function getMetaTags($codigo_institucion)
	{
		return (Object) DB::table('param.meta')
			->leftjoin('param.meta_institucion', function($join) use($codigo_institucion) {
				$join->on('param.meta.codigo_meta', '=', 'param.meta_institucion.codigo_meta')
					->where('param.meta_institucion.codigo_institucion', '=', $codigo_institucion)
					->where('param.meta_institucion.codigo_estado', '=', Estado::getState('active'));
	        })
	     	->select('meta_institucion.valor_meta_institucion', 'meta.nombre_meta')
	   		->lists('valor_meta_institucion', 'nombre_meta');
	}

	public static function getSocialLinks($codigo_institucion)
	{
		return (Object) DB::table('param.red_social')
			->leftjoin('param.red_social_instituci', function($join) use($codigo_institucion) {
				$join->on('param.red_social.codigo_red_social', '=', 'param.red_social_instituci.codigo_red_social')
					->where('param.red_social_instituci.codigo_institucion', '=', $codigo_institucion);
	        })
	     	->select('red_social_instituci.valor_red_social_institucion', 'red_social.nombre_red_social')
	   		->lists('valor_red_social_institucion', 'nombre_red_social');
	}

	public static function color($codigo_institucion)
    {
    	$colors = RegistroSesion::getColors();
    	return isset($colors[$codigo_institucion]) ? $colors[$codigo_institucion] : config('tuproyecto.color');
    }

	/**
	 * Defining Relations
	*/

	public function parametros()
    {
        return $this->hasMany('App\ParametroInstitucion','codigo_institucion','codigo_institucion');
    }

    public function metas()
    {
        return $this->hasMany('App\MetaInstitucion','codigo_institucion','codigo_institucion');
    }
}
