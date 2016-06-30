<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use Log, Lang;

use App\CategoriaClaseEspacio, App\ClaseEmprendimientoInstitucion;

class CategoriaClaseEspacioController extends Controller
{
    /**
     * Instantiate a new CategoriaClaseEspacioController instance.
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

    /**
     * Category Class Space
     *
     * @return Response
     */
    public function categoryClassSpace(Request $request)
    {
        if ($request->ajax()) {
            try {
                if($request->has('classInstitution'))
                {
                    $response = new \stdClass();
                    $response->success = true;
                    $options = [];
                    $classInstitution = ClaseEmprendimientoInstitucion::find($request->input('classInstitution'));
                    if($classInstitution instanceof ClaseEmprendimientoInstitucion ){
                        $classspace = CategoriaClaseEspacio::where('codigo_clase_emprendimiento', $classInstitution->codigo_clase_emprendimiento)->get();

                        if($classspace->count() > 0) {
                            foreach ($classspace as $space) {
                                $spaceItem = new \stdClass();
                                $spaceItem->codigo_categoria_clase_espacio = $space->codigo_categoria_clase_espacio;
                                $spaceItem->nombre_categoria_clase_espacio = $space->nombre_categoria_clase_espacio;
                                $options[] = $spaceItem;
                            }
                        }
                        $response->typeclass = $classInstitution->codigo_clase_emprendimiento;

                        $response->opciones = $options;
                        return response()->json($response);
                    } 
                    return response()->json(['success' => false, 'errors' => 'classInstitution no valido']);
                }
                return response()->json(['success' => false, 'errors' => 'classInstitution no valido']);
            }catch(\Exception $e){
                Log::error($e->getMessage());
                return response()->json(['success' => false, 'errors' => Lang::get('app.exception')]);
            }
        }
        abort(404);
    }
}
