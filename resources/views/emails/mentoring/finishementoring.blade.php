@extends('emails.layout')
@section('content')
	<p style="text-align:center">
		<!-- Cordialmente te informamos que tu solicitud realizada al mentor {{ $_requesting }} ha sido aceptada para iniciar el proceso de acompañamiento. -->

		{{ Lang::get('mentoring.processFinisihed', ['requesting' => $_requesting]) }}
	</p>

	@include('emails.calltoaction', ['label' => 'Ir a procesos de mentoria', 'action' => $_url_action, 'color' => $_inst_color])
@stop
