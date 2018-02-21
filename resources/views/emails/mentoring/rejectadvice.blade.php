@extends('emails.layout')
@section('content')
	<p style="text-align:center">
		Cordialmente te informammos que tu solicitud realizada al mentor {{ $_requesting }} de a cuerdo a su criterio de evaluacion no ha sido aceptada. Te invitamos a consultar otros Mentores para dar continuidad a tu proceso de acompañamiento.
	</p>

	@include('emails.calltoaction', ['label' => 'Revisa aquí', 'action' => $_url_action, 'color' => $_inst_color])
@stop
