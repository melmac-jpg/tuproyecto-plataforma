@extends('emails.layout')
@section('content')
	<p style="text-align:center">

		<!-- {{ transtp('mentoring.processAccept', ['requesting' => $_requesting, 'tituloMentoria' => $_title_mentoring]) }} -->
		El emprendedor <b>{{ $_requesting }}</b> aceptó lo realizado en la sesión <b>{{ $_title_mentoring }}</b> Cod. <b>{{ $_codigo_mentoria }}</b>.
		
	</p>

	@include('emails.calltoaction', ['label' => 'Ir a procesos de mentoria', 'action' => $_url_action, 'color' => $_inst_color])
@stop
