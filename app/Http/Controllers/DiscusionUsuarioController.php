<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use TuProyecto;
use DB, Log, Auth, Lang, App;

use App\Discusion, App\DiscusionUsuario, App\Estado, App\DiscusionInstitucion, App\RegistroSesion, App\Comentario, App\ComentarioDiscusion, App\Usuario, App\Modulo;

class DiscusionUsuarioController extends Controller
{
    /**
     * Instantiate a new DiscusionUsuarioController instance.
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

            if($request->has('user')) {

                // Decrypt src-params
                list($codigo_usuario) = TuProyecto::decryptSrcParams($request->user);
                if(!$codigo_usuario || !is_numeric($codigo_usuario)) {
                    App::abort(403);
                }
                $user = Usuario::find($codigo_usuario);
                if(!$user instanceof Usuario) {
                    abort(404);
                }
                return response()->json(DiscusionUsuario::getUserDiscussions($user->codigo_usuario));
            }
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
        if ($request->ajax()) {
            $data = $request->all();
            $discussion = new Discusion;
            if ($discussion->isValid($data)) {

                // Decrypt src-params
                list($codigo_usuario) = TuProyecto::decryptSrcParams($request->input('codigo_usuario'));

                if(!$codigo_usuario || !is_numeric($codigo_usuario)) {
                    App::abort(403);
                }

                DB::beginTransaction();
                try {
                    // Discussion
                    $discussion->fill($data);
                    $discussion->codigo_estado = Estado::getState('active');
                    $discussion->codigo_usuario = Auth::user()->codigo_usuario;
                    $discussion->codigo_modulo = Modulo::getModule('users');
                    $discussion->fecha_discucion = date('Y-m-d H:m:s');
                    $discussion->save();

                    // Discussion Product
                    $projectDiscussion = new DiscusionUsuario();
                    $projectDiscussion->codigo_discucion = $discussion->codigo_discucion;
                    $projectDiscussion->codigo_usuario = $codigo_usuario;
                    $projectDiscussion->codigo_estado = Estado::getState('active');
                    $projectDiscussion->fecha_discusion = date('Y-m-d H:m:s');
                    $projectDiscussion->save();

                    $discussionInstitution = new DiscusionInstitucion();
                    $discussionInstitution->codigo_discucion = $discussion->codigo_discucion;
                    $discussionInstitution->codigo_institucion = RegistroSesion::getInstitution();
                    $discussionInstitution->codigo_estado = Estado::getState('active');
                    $discussionInstitution->save();

                    // Prepare response
                    $response = DiscusionUsuario::buildDiscussion(DiscusionUsuario::getDataDiscussion($discussion->codigo_discucion));
                    $response->success = true;

                    // Commit Transaction
                    DB::commit();
                    return response()->json($response);
                }catch(\Exception $e){
                    DB::rollback();
                    Log::error($e->getMessage());
                    return response()->json(['success' => false, 'errors' => Lang::get('app.exception')]);
                }
            }
            return response()->json(['success' => false, 'errors' => $discussion->errors]);
        }
        abort(404);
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

                    // Set removed discussion
                    DiscusionInstitucion::where('codigo_discucion', '=', $discussion->codigo_discucion)
                    	->where('codigo_institucion', '=', RegistroSesion::getInstitution())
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

