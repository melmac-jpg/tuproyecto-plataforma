<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use Auth, Cache;

use App\Encuesta, App\PasoIngresoInstitucion, App\PasoUsuario, App\RegistroSesion, App\Estado, App\Modulo;

class EncuestaController extends Controller
{
    /**
     * Instantiate a new EncuestaController instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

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
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        list($survey, $id) = explode('-', $id);
        $survey = Encuesta::find($id);
        if(!$survey instanceof Encuesta) {
            abort(404);
        } 

        $url_survey = sprintf('www.surveygizmo.com/s3/%s/%s?%s=%s', $survey->codigo_surveygizmo, $survey->name_surveygizmo, $survey->keyname_surveygizmo, Auth::user()->codigo_usuario);

        return view('core.survey.survey', ['url_survey' => $url_survey]);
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

    /**
     * Callback response resource to surveygizmo.
     *
     * @return \Illuminate\Http\Response
     */
    public function callback(Request $request)
    {
        if ($request->has('survey')) {
            $survey = Encuesta::find($request->survey);
            if(!$survey instanceof Encuesta){
                abort(403);
            }

            // Check middleware requirements
            $step = PasoIngresoInstitucion::query()
                ->where('codigo_institucion', RegistroSesion::getInstitution())
                ->where('codigo_estado', Estado::getState('active'))
                ->where('codigo_modulo', Modulo::getModule('surveys'))
                ->where('codigo_recurso_modulo', $survey->codigo_encuesta)->first();
            if($step instanceof PasoIngresoInstitucion){
                $response = PasoUsuario::query()
                    ->where('codigo_institucion', $step->codigo_institucion)
                    ->where('codigo_paso_ingreso', $step->codigo_paso_ingreso)
                    ->where('codigo_usuario', Auth::user()->codigo_usuario)->first();
                if(!$response instanceof PasoUsuario) {
                    $response = new PasoUsuario();
                    $response->codigo_institucion = $step->codigo_institucion;
                    $response->codigo_paso_ingreso = $step->codigo_paso_ingreso;
                    $response->codigo_usuario = Auth::user()->codigo_usuario;
                    $response->fecha_paso_usuario = date('Y-m-d H:i:s');
                    $response->hora_paso_usuario = date('H:i:s');
                    $response->save();
                }

                // Remove cache Requirements Middleware
                Cache::forget( sprintf('_%s_%s_s', 'requirements_middleware', $response->codigo_institucion, $response->codigo_usuario) );
            }

            // Check stage middleware programs
            $step = RequisitoFase::query()
                ->where('codigo_institucion', RegistroSesion::getInstitution())
                ->where('paso_ingreso_institucion.codigo_estado', Estado::getState('active'))
                ->where('codigo_modulo', Modulo::getModule('surveys'))
                ->where('paso_ingreso_institucion.codigo_recurso_modulo', $survey->codigo_encuesta)->first();
            if($step instanceof PasoIngresoInstitucion){
            }

            return redirect()->route($request->has('redirect') ? $request->redirect: 'home');
        }
        abort(403);        
    }
    
}
