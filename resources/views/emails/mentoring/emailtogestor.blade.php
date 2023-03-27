@extends('emails.layout')
@section('content')
	<p style="text-align:center">
		Información de la sesión finalizada.
	</p>
	<ul>
		<li># Mentoría: <b>{{ $_codigo_asesoria }}</b></li>
		<li># Sesión: <b>{{ $_codigo_mentoria }}</b></li>
		<li>Fecha de aceptación de la sesión: <b>{{ $_fecha_aceptacion }}</b></li>
	</ul>
	<p>Categorías sugeridas:</p>
	<ul>
		@foreach ($_categorias_sugeridas as $categoria)
			<li>{{ $categoria }}</li>
		@endforeach
	</ul>

@stop
