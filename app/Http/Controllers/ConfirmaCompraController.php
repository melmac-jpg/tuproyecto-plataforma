<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use TuProyecto, Lang, Log, DB, Session;

use App\Compra;

class ConfirmaCompraController extends Controller
{
    /**
     * Instantiate a new CompradorController instance.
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
    public function show(Request $request, $id)
    {
        if ($request->ajax()) {

            // Decrypt src-params
            list($codigo_compra) = TuProyecto::decryptSrcParams($id);
            if(!$codigo_compra || !is_numeric($codigo_compra)) {
                abort(403);
            }

            $purchase = Compra::find($codigo_compra);
            if(!$purchase instanceof Compra) {
                abort(404);
            }
            // var_dump(Session::all());
            // die();
            $object = new \stdClass();
            $object->codigo_compra = TuProyecto::encryptSrcParams([$purchase->codigo_compra]);
            $object->codigo_tipo_pago = 1;
            // $object->codigo_tipo_envio = "shipping_$purchase->codigo_compra";
            $object->codigo_tipo_envio = session("shipping_$purchase->codigo_compra");
            return response()->json($object);
        }
        abort(404);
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
        if ($request->ajax()) {

            // Decrypt src-params
            list($codigo_compra) = TuProyecto::decryptSrcParams($id);
            if(!$codigo_compra || !is_numeric($codigo_compra)) {
                abort(403);
            }

            $purchase = Compra::find($codigo_compra);
            if(!$purchase instanceof Compra) {
                abort(404);
            }

            DB::beginTransaction();
            try {

                switch ($request->get('step')) {
                    case 'shipping':
                        Session::put("shipping_$purchase->codigo_compra", $request->get('shipping-type'));
                        Session::save();
                        // var_dump(Session::all());
                        // die();
                        // return response()->json(['success' => false, 'errors' => 'step shipping '.$request->get('shipping-type').' -> '.Session::get("shipping_$purchase->codigo_compra")]);
                        return response()->json(['success' => true]);
                        break;
                    
                    default:
                        return response()->json(['success' => false, 'errors' => Lang::get('app.exception')]);
                }

                Session::save();
                return response()->json(['success' => false, 'errors' => 'dropecamargo '.$purchase->codigo_compra]);
            }catch(\Exception $e){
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
    public function destroy($id)
    {
        //
    }
}
