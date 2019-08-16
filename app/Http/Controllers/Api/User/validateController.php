<?php

namespace App\Http\Controllers\Api\User;

use Illuminate\Http\Request;
use Tymon\JWTAuth\Contracts\JWTSubject;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use TuProyecto, Input;

use App\Usuario, App\Ciudad, App\UsuarioInstitucion, App\Persona, App\UserOauth;

class validateController extends Controller  implements JWTSubject
{
	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function index()
	{
		// 
	}

	/**
	 * Show the form for creating a new resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function create()
	{
		//
	}

	/**
	 * Store a newly created resource in storage.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @return \Illuminate\Http\Response
	 */
	public function store(Request $request)
	{
		$response = new \stdClass();

		$ciudad = trim(Input::get ('city'));
		$datos_ciudad = $this->getCityByName($ciudad);
		if($datos_ciudad instanceof Ciudad){
			$codigo_ciudad = $datos_ciudad->codigo_ciudad;                    
		}
		else{
			$response->success = false;
			$response->message = "error";
			return response()->json($response);
		}
		$nombre = trim(Input::get ('name'));
		$porciones = explode(" ", $nombre);
		$nombre = "";
		$primer_apellido = "";
		$segundo_apellido = "";
		
		if(count($porciones)==1){
			$nombre = $porciones[0];
		}else if(count($porciones)==2){
			$nombre = $porciones[0];	
			$primer_apellido = $porciones[1];
		}else if(count($porciones)==3){
			$nombre = $porciones[0]." ".$porciones[1];
			$primer_apellido = $porciones[2];
		}else if(count($porciones)==4){
			$nombre = $porciones[0]." ".$porciones[1];
			$primer_apellido = $porciones[2];
			$segundo_apellido = $porciones[3];
		}else{
			$nombre = $porciones[0]." ".$porciones[1];
			$primer_apellido = $porciones[2];
			$segundo_apellido = $porciones[3]." ".$porciones[4];
		}
		
		$correo = trim(Input::get ('email'));
		$cargo = trim(Input::get ('position'));        
		$celular = trim(Input::get ('phone'));
		$empresa = trim(Input::get ('company'));
		$nit = trim(Input::get ('identification'));
		$contrase = trim(Input::get ('password'));
		$ip = trim(Input::get ('ip'));

		$usuario = Usuario::getUserMail($correo);
		if(!$usuario instanceof Usuario){

			$newnickname = substr($this->unwantedCharacters($nombre), 0, 16);
			$nickname_usuario = $this->validateUserNickname(str_replace(" ", "", $newnickname));

			$nusuario = new Usuario;
			$nusuario->nombre_usuario = $nombre;
			$nusuario->nickname_usuario = $nickname_usuario;
			$nusuario->correo_electronico = $correo;
			if($celular!="")
				$nusuario->movil_usuario = $celular;                    
			$nusuario->codigo_estado = 8;
			$nusuario->codigo_ciudad = $codigo_ciudad;
			$nusuario->save();

			$codigo_usuario = $nusuario->codigo_usuario;

			$nusuario_institucion = new UsuarioInstitucion;
			$nusuario_institucion->codigo_usuario = $codigo_usuario;
			$nusuario_institucion->codigo_institucion = 38;	    			
			$nusuario_institucion->codigo_estado = 14;	    			                    
			$nusuario_institucion->fecha_registro_usuario = date('Y-m-d');
			$nusuario_institucion->hora_registro_usuario = date('H:m:i');
			$nusuario_institucion->save();
			
			$codigo_usuario_institucion = $nusuario_institucion->codigo_usuario_institucion;

			$npersona = new Persona;
			$npersona->codigo_usuario = $codigo_usuario;                    
			if($primer_apellido!="")
				$npersona->primer_apellido_persona = $primer_apellido;
			if($segundo_apellido!="")
				$npersona->segundo_apellido_persona = $segundo_apellido;
			$npersona->save();

			$response->success = true;
			$response->message = "create";            
		}
		else{
			$codigo_usuario = $usuario->codigo_usuario;
			$usuario_institucion = $this->getusuarioInstitucion($codigo_usuario, 38);
			if(!$usuario_institucion instanceof UsuarioInstitucion){
				$nusuario_institucion = new UsuarioInstitucion;
				$nusuario_institucion->codigo_usuario = $codigo_usuario;
				$nusuario_institucion->codigo_institucion = 38;
				$nusuario_institucion->codigo_estado = 14;
				$nusuario_institucion->codigo_rol = 3;
				$nusuario_institucion->fecha_registro_usuario = date('Y-m-d');
				$nusuario_institucion->hora_registro_usuario = date('H:m:i');
				$nusuario_institucion->save();
				$codigo_usuario_institucion = $nusuario_institucion->codigo_usuario_institucion;
				
				$response->success = true;
				$response->message = "create";            
			}
			else{
				$codigo_usuario_institucion = $usuario_institucion->codigo_usuario_institucion;
				
				$response->success = false;
				$response->message = "exist";
			}            
		}
		return response()->json($response);
	}

	/**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }

	public static function unwantedCharacters($string)
	{
		$string = trim($string);
		// Unwanted:  {UPPERCASE} ; / ? : @ & = + $ , . ! ~ * ' ( )
		$string = strtolower($string);
		// Strip accents
		$string = strtr(utf8_decode($string), utf8_decode('àáâãäçèéêëìíîïñòóôõöùúûüýÿÀÁÂÃÄÇÈÉÊËÌÍÎÏÑÒÓÔÕÖÙÚÛÜÝ'), 'aaaaaceeeeiiiinooooouuuuyyAAAAACEEEEIIIINOOOOOUUUUY');
		// Strip any unwanted characters
		$string = preg_replace("/[^a-z0-9_\s-]/", "", $string);
		return $string;
	}

	public function validateUserNickname($nombre_categoria, $contador = 0)
	{
		if(isset($nombre_categoria) && !empty($nombre_categoria)){

			$url_categoria_producto = $contador > 0 ? (strlen($nombre_categoria) >= 16) ? sprintf("%s%d",substr($nombre_categoria,0,-strlen($contador)),$contador) : sprintf("%s%d",$nombre_categoria, $contador) : $nombre_categoria;

			$query = Usuario::query();
			$query->select('usuario.*');
			$query->whereRaw("trim(lower(nickname_usuario)) ilike trim(lower('$url_categoria_producto'))");
			$categoria_producto = $query->first();

			$contador ++;
			if($categoria_producto instanceof Usuario){
				$url_categoria_producto = $this->validateUserNickname($nombre_categoria, $contador);
			}
			return $url_categoria_producto;
		}
		return str_random(16);
	}

	public static function getCityByName($city_name)
	{		
		$query = Ciudad::query();
		$query->whereRaw("nombre_ciudad like '%$city_name%'");		
		return $query->first();	
	}	
	
	public static function getusuarioInstitucion($codigo_usuario,$codigo_institucion){
		return UsuarioInstitucion::where('codigo_usuario', '=', $codigo_usuario)
		->where('codigo_institucion', '=', $codigo_institucion)
		->first();
	}

	public function getAuthenticatedUser()
	{
		try {
			if (!$user = JWTAuth::parseToken()->authenticate()) {
				return response()->json(['user_not_found'], 404);
			}
		} catch (Tymon\JWTAuth\Exceptions\TokenExpiredException $e) {
			return response()->json(['token_expired'], $e->getStatusCode());
		} catch (Tymon\JWTAuth\Exceptions\TokenInvalidException $e) {
			return response()->json(['token_invalid'], $e->getStatusCode());
		} catch (Tymon\JWTAuth\Exceptions\JWTException $e) {
			return response()->json(['token_absent'], $e->getStatusCode());
		}

		return response()->json(compact('user'));
	}

	public function register(Request $request)
	{		
		$validator = Validator::make($request->all(), [
			'name' => 'required|string|max:255',
			'email' => 'required|string|email|max:255|unique:user_oauth',
			'password' => 'required|string|min:6|confirmed',
		]);
		
		if($validator->fails()){			
			return response()->json($validator->errors()->toJson(), 400);
		}
		
		$user = UserOauth::create([
			'name' => $request->get('name'),
			'email' => $request->get('email'),
			'password' => Hash::make($request->get('password')),
		]);
		// $oauth = new UserOauth;
		// $oauth->name = $request->get('name');
		// $oauth->email = $request->get('email');
		// $oauth->password = Hash::make($request->get('password'));		
		// $oauth->save();

		$user = $oauth;

		// dd("Hola333");

		$token = JWTAuth::fromUser($user);

		return response()->json(compact('user','token'),201);
	}

	public function authenticate(Request $request)
	{
		$credentials = $request->only('email', 'password');

		try {
			if (! $token = JWTAuth::attempt($credentials)) {
				return response()->json(['error' => 'invalid_credentials'], 400);
			}
		} catch (JWTException $e) {
			return response()->json(['error' => 'could_not_create_token'], 500);
		}

		return response()->json(compact('token'));
	}
}
