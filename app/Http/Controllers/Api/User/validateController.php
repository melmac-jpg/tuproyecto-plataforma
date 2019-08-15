<?php

namespace App\Http\Controllers\Api\User;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use TuProyecto, Input;

use App\Usuario;

class validateController extends Controller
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
        $nombre = trim(Input::get ('name'));
        $cargo = trim(Input::get ('position'));
        $correo = trim(Input::get ('email'));
        $celular = trim(Input::get ('phone'));
        $empresa = trim(Input::get ('company'));
        $nit = trim(Input::get ('identification'));
        $contrase = trim(Input::get ('password'));

        $usuario = Usuario::getUserMail($correo);
        if($usuario instanceof Usuario){
            $response = "exist";
            return response()->json($response);
        }
        else{
            
            $response = "create";
            return response()->json($response);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show()
    {        
		// Decrypt src-params
        // list($codigo_usuario_encuesta) = TuProyecto::decryptSrcParams($id);
        // if(!$codigo_usuario_encuesta || !is_numeric($codigo_usuario_encuesta)) {
        //     abort(403);
        // }

        // $userSurvey = UsuarioEncuesta::find($codigo_usuario_encuesta);
        // if(!$userSurvey instanceof UsuarioEncuesta){
        // 	abort(403);
        // }

        // $user = Usuario::find($userSurvey->codigo_usuario);
        // if(!$user instanceof Usuario) {
        // 	abort(403);
        // }

        // // Get data
		// $answers = RespuestaEncuesta::getUserResponseSurvey($userSurvey);

		// // Prepare response
		// $response = new \stdClass();
		// switch ($userSurvey->codigo_encuesta) {
		// 	case Innpulsa::$challenge:
		// 		$response->identificacion_usuario = $user->identificacion_usuario;
		// 		$response->report = Innpulsa::aldeaReport($answers, $userSurvey);
        //     break;
        //     case Innpulsa::$challenge_empodera:
		// 		$response->identificacion_usuario = $user->identificacion_usuario;
		// 		$response->report = Innpulsa::aldeaReport($answers, $userSurvey);
		// 	break;
		// 	case Dinamiza::$diagnostic:
		// 		$response->identificacion_usuario = $user->identificacion_usuario;
		// 		$response->report = Dinamiza::diagnosticReport($answers, $userSurvey);
		// 		break;
		// }

    	// return response()->json($response);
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
