<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use Log;

class AdjuntoEncuestaController extends Controller
{
    /**
     * Instantiate a new AdjuntoEncuestaController instance.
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
        // if($request->ajax()) {
            // return Response::json(AdjuntoUsuario::getAttachedUser());
        // }
        // abort(404);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // if($request->ajax()) {
            $data = $request->all();

            // return response()->json(['success' => false, 'errors' => 'Hola mundo error']);

            // Decrypt src-params
            // list($codigo_usuario) = TuProyecto::decryptSrcParams(Input::get('codigo_usuario'));
            // if(!$codigo_usuario || !is_numeric($codigo_usuario)) {
            //     App::abort(403);
            // }
            // $user = Usuario::find($codigo_usuario);
            // if(!$user instanceof Usuario) {
            //     App::abort(404);
            // }

            // $attachedUser = new AdjuntoUsuario;
            // if ($attachedUser->isValid($data)) {
            //     DB::beginTransaction();
                try {
                    if ($request->hasFile('file'))
                    {
                        $file = $request->file('file');
            //             $result = Adjunto::upload($file->getRealPath(), $file->getClientOriginalName(), 'document');
            //             if(is_object($result) && $result->success === true) {
            //                 // Adjunto
            //                 $attached = new Adjunto();
            //                 $attached->codigo_tipo_adjunto = TipoAdjunto::getTypeAttached('document');
            //                 $attached->direccion_adjunto = $result->file_path;
            //                 $attached->nombre_adjunto = $file->getClientOriginalName();
            //                 $attached->save();

            //                 // Adjunto Usuario
            //                 $attachedUser->fill($data);
            //                 $attachedUser->codigo_adjunto = $attached->codigo_adjunto;
            //                 $attachedUser->codigo_usuario = $user->codigo_usuario;
            //                 $attachedUser->codigo_institucion = RegistroSesion::getInstitution();
            //                 $attachedUser->codigo_estado = Estado::getState('active');
            //                 $attachedUser->codigo_privacidad_contenido = Input::get('codigo_privacidad_contenido');
            //                 $attachedUser->fecha_adjunto_usuario = date('Y-m-d');
            //                 $attachedUser->hora_adjunto_usuario = date('H:i:s');
            //                 $attachedUser->save();

            //                 // Prepare response
            //                 $response = AdjuntoUsuario::buildAttached(AdjuntoUsuario::getDataAttached($attachedUser->codigo_adjunto, $attachedUser->codigo_usuario));
            //                 $response->success = true;
        
            //                 // Commit Transaction
            //                 DB::commit();
            //                 return Response::json($response);
                                return response()->json(['success' => true, 'file' => 'OK']);

            //             }
                    }
            //         DB::rollback();
                    return response()->json(['success' => false, 'errors' => trans('app.exception')]);
                }catch(\Exception $e) {
            //         DB::rollback();
                    Log::error($e->getMessage());
                    return response()->json(['success' => false, 'errors' => trans('app.exception')]);
                }
            // }
            // return Response::json(array('success' => false, 'errors' => $attachedUser->errors));
        // }
        // abort(404);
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
