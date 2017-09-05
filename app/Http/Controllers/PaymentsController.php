<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class PaymentsController extends Controller
{
	/**
	* Instantiate a new PaymentsController instance.
	*/
	public function __construct()
	{
		$this->middleware('react', ['only' => ['index']]);
	}

	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function index(Request $request)
	{
		$data['key'] = 'pk_test_PusmBBxmdVmMBWs42wQvDa2q';
		if($request->has('course')) {
			$data['title'] = 'Programación de Android desde Cero +35 horas';
			$data['pricing'] = '289900';
			$data['detail'] = '1 hora de video bajo demanda';
		}

		$user = $request->user();
		$purchaser = [
			'name' => $user->getName(),
			'documentid' => $user->identificacion_usuario,
			'email' => $user->correo_electronico,
			'address' => $user->direccion_usuario,
			'cellphone' => $user->movil_usuario
		];
		$data['purchaser'] = $purchaser;

		return view('layout.document.layout', ['payment' => $data]);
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
		// $token = [
		// 	'card' => [
		// 		'number'    => '4242424242424242',
		// 		'exp_month' => 10,
		// 		'cvc'       => 314,
		// 		'exp_year'  => 2020
		// 	]
		// ];

		return $request->all();

		// $request->user()->subscription('monthly')->create($token, [
		// 	'email' => 'dropecamargo@gmail.com', 'description' => 'Our First Customer'
		// ]);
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
	 * Display pricing.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function pricing()
	{
		return view('public.payments.pricing');
	}
}
