<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use TuProyecto;
use Auth, Input, DB, Log, Lang;
use App\GrupoProyecto, App\Estado, App\Grupo;

class GrupoEquipoController extends Controller
{

    /**
     * Instantiate a new GrupoEquipoController instance.
     */
    public function __construct()
    {
        $this->middleware('auth', ['except' => ['index','showUrl']]);
        $this->middleware('intended', ['only' => ['index', 'showUrl']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('core/group/main');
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
        if($request->ajax()) {
            // Decrypt src-params
            list($codigo_proyecto) = TuProyecto::decryptSrcParams($request->codigo_proyecto);
            if(!$codigo_proyecto || !is_numeric($codigo_proyecto)) {
                App::abort(403);
            }

            $groupteam = Grupo::find($codigo_proyecto);
            if(!$groupteam instanceof Grupo) {
                App::abort(404);
            }

            DB::beginTransaction();
            try {
               $state_join = null;
                switch ($request->statejoin) {
                    case 'desert':
                        GrupoProyecto::addJoinGroup($groupteam);
                        $state_join = 'join';
                    break;
                    case 'join':
                        if ($request->has('cancel_request')) {
                            GrupoProyecto::cancelJoinGroup($groupteam);
                            $state_join = 'desert';
                        }
                    break;
                }
                // Commit Transaction
                DB::commit();
                return response()->json(['success' => true, 'statejoin' => $state_join]);

            }catch(\Exception $e){
                DB::rollback();
                Log::error($e->getMessage());
                return response()->json(['success' => false, 'errors' => Lang::get('app.exception')]);
            }
        }
        App::abort(404);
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
}
