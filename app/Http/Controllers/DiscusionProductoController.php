<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use TuProyecto;
use DB, Log, Auth, Lang;

use App\Discusion, App\DiscusionProducto, App\Estado, App\DiscusionInstitucion, App\RegistroSesion, App\Comentario, App\ComentarioDiscusion, App\Producto, App\Modulo;

class DiscusionProductoController extends Controller
{
    /**
     * Instantiate a new DiscusionProductoController instance.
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
            if($request->has('product')) {
                $product = Producto::getProductUrl($request->product);
                if(!$product instanceof Producto) {
                    abort(404);
                }
                return response()->json(DiscusionProducto::getProductDiscussions($product->codigo_producto));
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
                list($codigo_producto) = TuProyecto::decryptSrcParams($request->input('codigo_producto'));
                if(!$codigo_producto || !is_numeric($codigo_producto)) {
                    App::abort(403);
                }

                DB::beginTransaction();
                try {
                    // Discussion
                    $discussion->fill($data);
                    $discussion->codigo_estado = Estado::getState('active');
                    $discussion->codigo_usuario = Auth::user()->codigo_usuario;
                    $discussion->codigo_modulo = Modulo::getModule('marketplace');
                    $discussion->fecha_discucion = date('Y-m-d H:m:s');
                    $discussion->save();

                    // Discussion Product
                    $productDiscussion = new DiscusionProducto();
                    $productDiscussion->codigo_discucion = $discussion->codigo_discucion;
                    $productDiscussion->codigo_producto = $codigo_producto;
                    $productDiscussion->codigo_estado = Estado::getState('active');
                    $productDiscussion->fecha_discusion = date('Y-m-d H:m:s');
                    $productDiscussion->save();

                    $discussionInstitution = new DiscusionInstitucion();
                    $discussionInstitution->codigo_discucion = $discussion->codigo_discucion;
                    $discussionInstitution->codigo_institucion = RegistroSesion::getInstitution();
                    $discussionInstitution->codigo_estado = Estado::getState('active');
                    $discussionInstitution->save();

                    // Prepare response
                    $response = DiscusionProducto::buildDiscussion(DiscusionProducto::getDataDiscussion($discussion->codigo_discucion));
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
