<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use TuProyecto;
use DB, Log, Auth, Lang;

use App\Discusion, App\DiscusionCurso, App\Estado, App\Curso, App\DiscusionInstitucion, App\RegistroSesion, App\Asesoria;

class DiscusionController extends Controller
{

    /**
     * Instantiate a new DiscusionController instance.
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
    public function index(Request $request)
    {
    	if($request->ajax()) {
    		return response()->json(Discusion::getDiscussions($request));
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
    public function show(Request $request, $id)
    {
        // Decrypt url
        list($url, $codigo_discusion) = explode('-', $id);
        if(!$codigo_discusion || !is_numeric($codigo_discusion)) {
            abort(403);
        }

        $discussion = Discusion::getDataDiscussion($codigo_discusion);
        if(!$discussion instanceof Discusion) {
            abort(404);
        }

        switch ($discussion->origin) {
            case 'advice':
                $advice = Asesoria::find($discussion->codigo_asesoria);
                if(!in_array(Auth::user()->codigo_usuario, $advice->getAllowedUsers())) {
                    abort(403);
                }
            break;
            default:
                //
            break;
        }

        if ($request->ajax()) {
            return response()->json(Discusion::buildDiscussion(Discusion::getDataDiscussion($discussion->codigo_discucion)));
        }
        return view('core/discussion/main');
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
    public function destroy(Request $request, $id)
    {
       if ($request->ajax()) {
            // Decrypt src-params
            list($codigo_discusion) = TuProyecto::decryptSrcParams($id);
            if(!$codigo_discusion || !is_numeric($codigo_discusion)) {
                abort(403);
            }
            $discussion = Discusion::find($codigo_discusion);
            if(!$discussion instanceof Discusion) {
                abort(404);
            }
            // Validate user update discussion
            if(Auth::user()->codigo_usuario == $discussion->codigo_usuario) {
                DB::beginTransaction();
                try {
                    // Set removed discussion
                    Discusion::where('codigo_discucion', '=', $discussion->codigo_discucion)
                        ->update(['codigo_estado' => Estado::getState('removed')]);

                    DB::commit();
                    return response()->json(['success' => true]);
                }catch(\Exception $e){
                    DB::rollback();
                    Log::error($e->getMessage());
                    return response()->json(['success' => false, 'errors' => Lang::get('app.exception')]);
                }
            }
            abort(403);
        }
        abort(404);
    }
}
