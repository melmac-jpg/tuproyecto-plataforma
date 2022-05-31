@extends('emails.layout')
@section('content')
	<p style="text-align:center">
		<!-- Cordialmente te informamos que tu solicitud realizada al mentor {{ $_requesting }} ha sido aceptada para iniciar el proceso de acompañamiento. -->

		<!--{{ transtp('mentoring.processFinisihed', ['requesting' => $_requesting, 'tituloMentoria' => $_title_mentoring]) }}-->
		Tu Mentor {{ $_requesting }} ha finalizado la sesión de mentoria 
		<b>#{{ $_sessionID }}</b> {{ $_title_mentoring }}, 
		ingresa al siguiente link para validar y aceptar lo realizado.
	</p>
	<ul>
		<li>Fecha y hora programada para la sesión: <b>{{ $_dateAndHour }}</b></li>
		<li>Duracion registrada por el mentor: <b>{{ $_duration_mentoring }}</b></li>
		<li>Descripcion de la sesión: <b>{{ $_description_mentoring }}</b></li>
		<li>Codigo de la sesión: <b>#{{ $_sessionID }}</b></li>
	</ul>

	@include('emails.calltoaction', ['label' => 'Ir a procesos de mentoria', 'action' => $_url_action, 'color' => $_inst_color])
@stop
