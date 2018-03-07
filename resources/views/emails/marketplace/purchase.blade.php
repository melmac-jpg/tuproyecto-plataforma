@extends('emails.layout')

@section('content')
	<p style="text-align:center">
		Un empresario adquirió tu servicio.
	</p>

	@include('emails.calltoaction', ['label' => 'Revisa quién es aquí', 'action' => "$_url_action", 'color' => $_inst_color])
@stop
