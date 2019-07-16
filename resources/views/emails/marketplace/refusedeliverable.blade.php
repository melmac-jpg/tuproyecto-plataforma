@extends('emails.layout')

@section('content')
	<p style="text-align:center">
		El empresario {{ $_purchaser }} rechazo los entregables de {{ $_project }} debido a que {{ $_comment }}.
	</p>

	@include('emails.calltoaction', ['label' => 'Carga los entregables aquí', 'action' => "$_url_action", 'color' => $_inst_color])
@stop

