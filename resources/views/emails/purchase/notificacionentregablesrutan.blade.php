@extends('emails.layout')

@section('content')

	<p>
        <span># Compra {{ $_id_sale }}</span>
        <br>
        <br>
		El día {{ date('d') }} de {{ date('m') }} del {{ date('Y') }} el comprador {{ $_name_seller }} envío los entregables para su revisión.
	</p>
	<p>
		Cordialmente

		Corporación Ruta N.
	</p>
@stop

