<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use TuProyecto;
use DB, Log, Auth, Lang;

use App\Discusion, App\DiscusionUsuario, App\Estado, App\DiscusionInstitucion, App\RegistroSesion, App\Comentario, App\ComentarioDiscusion;

class DiscusionUsuarioController extends Controller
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
            return response()->json(DiscusionUsuario::getUserDiscussions());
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

                    //validation exist Discussion
                    $validationDiscussion = DiscusionUsuario::getDiscussionUser($codigo_usuario);

                    if($validationDiscussion instanceof DiscusionUsuario) {
                       
                        // Discusion
                        $comentario = new Comentario;
                        $comentario->texto_comentario = $request->texto_discucion;
                        $comentario->codigo_usuario = Auth::user()->codigo_usuario;
                        $comentario->fecha_comentario = date('Y-m-d');
                        $comentario->hora_comentario = date('H:i:s');
                        $comentario->save();

                        // Comment discusion
                        $commentDiscussion = new ComentarioDiscusion;
                        $commentDiscussion->codigo_discucion = $validationDiscussion->codigo_discucion;
                        $commentDiscussion->codigo_comentario = $comentario->codigo_comentario;
                        $commentDiscussion->codigo_estado = Estado::getState('active');
                        $commentDiscussion->save();

                    }else{

                        // Discusion
                        $discussion->fill($data);
                        $discussion->codigo_estado = Estado::getState('active');
                        $discussion->codigo_usuario = Auth::user()->codigo_usuario;
                        $discussion->save();

                        // Discusion Usuario
                        $courseDiscussion = new DiscusionUsuario();
                        $courseDiscussion->codigo_discucion = $discussion->codigo_discucion;
                        $courseDiscussion->codigo_usuario = $codigo_usuario;
                        $courseDiscussion->codigo_estado = Estado::getState('active');
                        $courseDiscussion->fecha_discusion_usuario = date('Y-m-d');
                        $courseDiscussion->hora_discusion_usuario = date('H:i:s');
                        $courseDiscussion->save();

                        $discussionInstitution = new DiscusionInstitucion();
                        $discussionInstitution->codigo_discucion = $discussion->codigo_discucion;
                        $discussionInstitution->codigo_institucion = RegistroSesion::getInstitution();
                        $discussionInstitution->codigo_estado = Estado::getState('active');
                        $discussionInstitution->save();

                    }    

                    // Commit Transaction
                    DB::commit();
                    return response()->json(['success' => true]);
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
    public function destroy($id)
    {
        //
    }
}
