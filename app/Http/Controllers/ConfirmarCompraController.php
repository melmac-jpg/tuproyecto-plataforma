<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use TuProyecto, DB, Log, Auth, Lang, URL, SendEmail, Input;

use App\Producto, App\Compra, App\TipoEnvio, App\TipoPago, App\Usuario, App\Estado, App\RegistroSession, App\DetalleVoucher, App\ConsumoVoucher;

class ConfirmarCompraController extends Controller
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
    public function edit(Request $request, $id)
    {
        // Decrypt src-params
        list($codigo_compra) = TuProyecto::decryptSrcParams($id);
        if(!$codigo_compra || !is_numeric($codigo_compra)) {
            abort(403);
        }

        $purchase = Compra::find($codigo_compra);
        if(!$purchase instanceof Compra) {
            abort(404);
        }

        // Validate secure transaction, only the buyer   
        if( !in_array(Auth::user()->codigo_usuario, [$purchase->codigo_usuario]) ) {
            abort(403);   
        }

        // Validate previus requierement
        if (!$request->session()->has("shipping_$purchase->codigo_compra")) {
            return redirect()->route('marketplace.compras.shipping.edit', TuProyecto::encryptSrcParams([$purchase->codigo_compra]));
        }

        // Validate previus requierement
        if (!$request->session()->has("payment_$purchase->codigo_compra")) {
            return redirect()->route('marketplace.compras.payment.edit', TuProyecto::encryptSrcParams([$purchase->codigo_compra]));
        }

        $product = Producto::find($purchase->codigo_producto);
        if(!$product instanceof Producto) {
            abort(404);
        }
        
        $shipping = TipoEnvio::find($request->session()->get("shipping_$purchase->codigo_compra"));
        if(!$shipping instanceof TipoEnvio) {
            abort(404);
        }

        $payment = TipoPago::find($request->session()->get("payment_$purchase->codigo_compra"));
        if(!$payment instanceof TipoPago) {
            abort(404);
        }

        return view('public/marketplace/purchase/purchase', ['action' => 'confirm', 
            'purchase' => $purchase, 
            'product' => $product,
            'shipping' => $shipping,
            'payment' => $payment
        ]);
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
        if (!$request->ajax()) {

            // Decrypt src-params
            list($codigo_compra) = TuProyecto::decryptSrcParams($id);
            if(!$codigo_compra || !is_numeric($codigo_compra)) {
                abort(403);
            }

            $purchase = Compra::find($codigo_compra);
            if(!$purchase instanceof Compra) {
                abort(404);
            }

            $product = Producto::find($purchase->codigo_producto);
            if(!$product instanceof Producto) {
                abort(404);
            }

            // Validate secure transaction, only the buyer   
            if( !in_array(Auth::user()->codigo_usuario, [$purchase->codigo_usuario]) ) {
                abort(403);   
            }

            $shipping = TipoEnvio::find($request->session()->get("shipping_$purchase->codigo_compra"));
            if(!$shipping instanceof TipoEnvio) {
                abort(404);
            }

            $payment = TipoPago::find($request->session()->get("payment_$purchase->codigo_compra"));
            if(!$payment instanceof TipoPago) {
                abort(404);
            }

            DB::beginTransaction();
            try {

                $purchase->codigo_tipo_envio = $shipping->codigo_tipo_envio;
                $purchase->codigo_tipo_pago = $payment->codigo_tipo_pago;
                $purchase->codigo_estado = Estado::getState('confirm');
                $purchase->save();

                if($purchase->codigo_tipo_pago == TipoPago::getTypePayment('voucher')){

                    $saldoVoucher = DetalleVoucher::getDetailVoucher();
                    if(!$saldoVoucher instanceof DetalleVoucher) {
                        abort(404);  
                    }

                    // if($saldoVoucher->total_voucher < $purchase->valor_total_compra){
                    //     $total = $saldoVoucher->total_voucher;
                    //     return response()->json(['success' => false, 'errors' => sprintf("%s %s", "no te alcanza, tu  saldo en voucher es de ", $total)]);
                    // }

                    $saldo = $purchase->validateVoucher();

                    DB::commit();
                    dd($saldo);

                }

                // Mail notification
                $data = [];
                $data['_subject'] = Lang::get('purchase.confirm.sale.subject', ['product' => $product->nombre_producto]);
                $data['_template'] = 'emails.purchase.notificationsale';
                
                // Data Template
                $data['_name_user_action'] = $purchase->purchaser->nombre_usuario;
                $data['_url_user_action'] = URL::route('usuario.nickname',['nickname' =>$purchase->purchaser->nickname_usuario], false);
                $data['_to'] = $purchase->seller->correo_electronico;
                $data['_to_name'] = $purchase->seller->nombre_usuario;
                $data['_url_product'] = URL::route('marketplace.show',['marketplace' =>$purchase->url_producto], false);
                $data['_name_product'] = $product->nombre_producto;
                $data['_image_product'] = $product->imagen_producto;
                $data['_total_value_purchase'] = $purchase->valor_total_compra;
                $data['_total_value_points'] = $purchase->valor_total_puntos;
                $data['_product_unit'] = $purchase->unidad_producto;
                $data['_payment'] = $payment->nombre_tipo_pago;
                $data['_shipping'] = $shipping->nombre_tipo_envio;
                $data['_email_purchaser'] = $purchase->purchaser->correo_electronico;
                $data['_phones_purchaser'] = sprintf('%s %s %s', $purchase->purchaser->telefono_usuario, '-' , $purchase->purchaser->movil_usuario);

                SendEmail::notification($data);

                DB::commit();
                // return redirect()->route( 'marketplace.compras.success', ['purchase' => TuProyecto::encryptSrcParams([$purchase->codigo_compra])] );
            }catch(\Exception $e){
                DB::rollback();
                Log::error($e->getMessage());
                abort(500);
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

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function success(Request $request, $id)
    {
        if (!$request->ajax()) {

            // Decrypt src-params
            list($codigo_compra) = TuProyecto::decryptSrcParams($id);
            if(!$codigo_compra || !is_numeric($codigo_compra)) {
                abort(403);
            }

            $purchase = Compra::find($codigo_compra);
            if(!$purchase instanceof Compra) {
                abort(404);
            }

            // Validate secure transaction, only the buyer   
            if( !in_array(Auth::user()->codigo_usuario, [$purchase->codigo_usuario]) ) {
                abort(403);   
            }

            $seller = Usuario::find($purchase->seg_codigo_usuario);
            if(!$seller instanceof Usuario) {
                abort(404);
            }

            return view('public/marketplace/purchase/success', [
                'purchase' => $purchase, 
                'seller' => $seller
            ]);
        }
        abort(404);
    }
}
