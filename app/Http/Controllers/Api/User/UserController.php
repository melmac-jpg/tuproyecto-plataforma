<?php

namespace App\Http\Controllers\Api\User;

use Illuminate\Http\Request;
use Tymon\JWTAuth\Contracts\JWTSubject;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use TuProyecto, Input, URL, SendEmail, Hash;

use App\Usuario, App\Ciudad, App\UsuarioInstitucion, App\Persona, App\UserOauth, App\TerminosCondiciones, App\AceptacionTerminos, App\RegistroSesion, App\Institucion, App\Estado;

class UserController extends Controller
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
		$correo_electronico_usuario = "";
		if(!$usuario instanceof Usuario){

			// $newnickname = substr($this->unwantedCharacters($nombre), 0, 16);
			// $nickname_usuario = $this->validateUserNickname(str_replace(" ", "", $newnickname));

			$nusuario = new Usuario;
			$nusuario->nombre_usuario = $nombre;
			// $nusuario->nickname_usuario = $nickname_usuario;
			$nusuario->correo_electronico = $correo;
			if($celular!="")
				$nusuario->movil_usuario = $celular;                    
			$nusuario->codigo_estado = 8;
			$nusuario->codigo_ciudad = $codigo_ciudad;
			$nusuario->password = Hash::make($contrase);
			$nusuario->save();

			$codigo_usuario = $nusuario->codigo_usuario;
			$correo_electronico_usuario = $nusuario->correo_electronico;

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

			$terms = TerminosCondiciones::termsAndConditions(TerminosCondiciones::getTypeTerms('terms'));
			if($terms instanceof TerminosCondiciones) {
				$acceptanceTerms = AceptacionTerminos::where('codigo_usuario_institucion', $codigo_usuario_institucion)->where('codigo_version_terminos', $terms->codigo_version_terminos)->first();
				if(!$acceptanceTerms instanceof AceptacionTerminos) {
					$acceptanceTerms = new AceptacionTerminos();
					$acceptanceTerms->codigo_usuario_institucion = $codigo_usuario_institucion;
					$acceptanceTerms->codigo_version_terminos = $terms->codigo_version_terminos;
					$acceptanceTerms->codigo_estado = Estado::getState('active');
					$acceptanceTerms->fecha_aceptacion_terminos = date('Y-m-d H:i:s');
					$acceptanceTerms->save();
				}
			}

			// Privacy
			$privacy = TerminosCondiciones::termsAndConditions(TerminosCondiciones::getTypeTerms('privacy'));
			if($privacy instanceof TerminosCondiciones) {
				$acceptanceTerms = AceptacionTerminos::where('codigo_usuario_institucion', $codigo_usuario_institucion)->where('codigo_version_terminos', $privacy->codigo_version_terminos)->first();
				if(!$acceptanceTerms instanceof AceptacionTerminos) {
					$acceptanceTerms = new AceptacionTerminos();
					$acceptanceTerms->codigo_usuario_institucion = $codigo_usuario_institucion;
					$acceptanceTerms->codigo_version_terminos = $privacy->codigo_version_terminos;
					$acceptanceTerms->codigo_estado = Estado::getState('active');
					$acceptanceTerms->fecha_aceptacion_terminos = date('Y-m-d H:i:s');
					$acceptanceTerms->save();
				}
			}

			$response->success = true;
			$response->message = "create";            
		}
		else{
			$codigo_usuario = $usuario->codigo_usuario;
			$nuevo_usuario = Usuario::find($codigo_usuario);
			if($nuevo_usuario instanceof Usuario){
				$correo_electronico_usuario = $nuevo_usuario->correo_electronico;
			}			
			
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

				// $terms = TerminosCondiciones::termsAndConditions(TerminosCondiciones::getTypeTerms('terms'));
				// if($terms instanceof TerminosCondiciones) {
				// 	$acceptanceTerms = AceptacionTerminos::where('codigo_usuario_institucion', $codigo_usuario_institucion)->where('codigo_version_terminos', $terms->codigo_version_terminos)->first();
				// 	if(!$acceptanceTerms instanceof AceptacionTerminos) {
				// 		$acceptanceTerms = new AceptacionTerminos();
				// 		$acceptanceTerms->codigo_usuario_institucion = $codigo_usuario_institucion;
				// 		$acceptanceTerms->codigo_version_terminos = $terms->codigo_version_terminos;
				// 		$acceptanceTerms->codigo_estado = Estado::getState('active');
				// 		$acceptanceTerms->fecha_aceptacion_terminos = date('Y-m-d H:i:s');
				// 		$acceptanceTerms->save();
				// 	}
				// }

				// // Privacy
				// $privacy = TerminosCondiciones::termsAndConditions(TerminosCondiciones::getTypeTerms('privacy'));
				// if($privacy instanceof TerminosCondiciones) {
				// 	$acceptanceTerms = AceptacionTerminos::where('codigo_usuario_institucion', $codigo_usuario_institucion)->where('codigo_version_terminos', $privacy->codigo_version_terminos)->first();
				// 	if(!$acceptanceTerms instanceof AceptacionTerminos) {
				// 		$acceptanceTerms = new AceptacionTerminos();
				// 		$acceptanceTerms->codigo_usuario_institucion = $codigo_usuario_institucion;
				// 		$acceptanceTerms->codigo_version_terminos = $privacy->codigo_version_terminos;
				// 		$acceptanceTerms->codigo_estado = Estado::getState('active');
				// 		$acceptanceTerms->fecha_aceptacion_terminos = date('Y-m-d H:i:s');
				// 		$acceptanceTerms->save();
				// 	}
				// }
				
				$response->success = true;
				$response->message = "create";            
			}
			else{
				$codigo_usuario_institucion = $usuario_institucion->codigo_usuario_institucion;
				
				$response->success = false;
				$response->message = "exist";
			}            
		}

		if($response->success == true){
			if($correo_electronico_usuario){
				$data = [];
				switch (RegistroSesion::getInstitution()) {
					case Institucion::getInstitution('redcoo'):
						$data['_template'] = 'emails.custom.redcoo.confirmmail';
						break;

					default:
						$data['_template'] = 'emails.user.confirmmail';
						$data['body'] = trans('app.confirm.mail.body');
						break;
				}

				$data['_subject'] = trans('app.confirm.mail.subject');
				$data['_to'] = $correo_electronico_usuario;
				$data['_url_action'] = URL::route('usuario.confirmacion.confirmar', ['email' => TuProyecto::encryptSrcParams([$correo_electronico_usuario])], false);

				// SendEmail::notification($data);
			}			
		}

		return response()->json($response);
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
}
