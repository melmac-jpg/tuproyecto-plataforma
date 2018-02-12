@extends('emails.layout')

@section('content')
	<p style="text-align:center">
		El asesor {{ $_seller }} ajustó los entregables del servicio {{ $_project }} del empresario {{ $_purchaser }}
	</p>

	@include('emails.calltoaction', ['label' => 'Revisa los entregables aquí', 'action' => "$_url_action", 'color' => $_inst_color])
@stop
