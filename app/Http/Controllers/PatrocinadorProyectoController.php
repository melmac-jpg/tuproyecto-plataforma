<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use Response, Auth, App, Input, DB, Lang;

use App\PatrocinadorProyecto, App\Estado, App\Patrocinador;

class PatrocinadorProyectoController extends Controller
{

    /**
     * Instantiate a new PatrocinadorProyectoController instance.
    */
    public function __construct()
    {
        $this->middleware('auth', ['except' => ['index']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if($request->ajax()) {
            return response()->json(PatrocinadorProyecto::getSponsorsProject());
        }
        abort(404);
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
        if($request->ajax()) {
            $sponsor = Patrocinador::find($id);
            if(!$sponsor instanceof Patrocinador) {
                abort(404);
            }

            DB::beginTransaction();
            try {
                $sponsorProject = PatrocinadorProyecto::where('codigo_patrocinador', '=', $sponsor->codigo_patrocinador)->where('codigo_proyecto','=', $request->codigo_proyecto)->first();
                if($sponsorProject instanceof PatrocinadorProyecto) {
                    if($sponsorProject->codigo_estado != Estado::getState('active')) {
                        PatrocinadorProyecto::where('codigo_patrocinador', '=', $sponsorProject->codigo_patrocinador)->where('codigo_proyecto', '=', $sponsorProject->codigo_proyecto)->update(['codigo_estado' => Estado::getState('active')]);
                    }
                }else{
                    $sponsorProject = new PatrocinadorProyecto;
                    $sponsorProject->codigo_patrocinador = $sponsor->codigo_patrocinador;
                    $sponsorProject->codigo_proyecto = $request->codigo_proyecto;
                    $sponsorProject->codigo_estado = Estado::getState('active');
                    $sponsorProject->save();
                }


                // Prepare response
                $response = PatrocinadorProyecto::buildProjectSponsor($sponsor);
                $response->success = true;

                // Commit Transaction
                DB::commit();
                return Response::json($response);

               //  // Commit Transaction
               //  DB::commit();
               // return response()->json(['success' => true, 'codigo_patrocinador' => $sponsor->codigo_patrocinador, 'nombre_patrocinador' => $sponsor->nombre_patrocinador]);

            }catch(\Exception $e){
                DB::rollback();
                Log::error($e->getMessage());
                return response()->json(['success' => false, 'errors' => Lang::get('app.exception')]);
            }
        }
        abort(404);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        if($request->ajax()) {
            DB::beginTransaction();
            try {
                // Set removed state
                PatrocinadorProyecto::where('codigo_patrocinador', '=', $id)->where('codigo_proyecto', '=', $request->codigo_proyecto)->update(['codigo_estado' => Estado::getState('removed')]);

                DB::commit();
                return response()->json(['success' => true]);

            }catch(\Exception $e){
                DB::rollback();
                Log::error($e->getMessage());
                return response()->json(['success' => false, 'errors' => Lang::get('app.exception')]);
            }
        }
        abort(404);
    }
}
