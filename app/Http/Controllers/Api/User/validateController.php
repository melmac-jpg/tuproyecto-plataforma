<?php

namespace App\Http\Controllers\Api\User;

use Tymon\JWTAuth\Contracts\JWTSubject;
use JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use TuProyecto, Input;

use App\Usuario, App\Ciudad, App\UsuarioInstitucion, App\Persona;

class validateController extends Controller implements JWTSubject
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
        $nombre = $porciones[0]." ".$porciones[1];
        $primer_apellido = $porciones[2];
        $segundo_apellido = $porciones[3];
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

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }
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

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show()
    {        
        // 
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
