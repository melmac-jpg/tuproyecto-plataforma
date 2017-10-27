@extends('emails.layout')
@section('content')
	<p style="text-align:center">
		Ayudar a los demás es una de las acciones más gratificantes, aun más cuando lo haces con tu tiempo, conocimiento y experiencia. {{ $_requesting }} ha encontrado en tu perfil de mentor la posibilidad de crecer con su proyecto/empresa {{ $_entity }}. Sí consideras que es posible ayudarle con el siguiente tema:
	</p>
	<p style="text-align:center">{{ $_desc }} </p>
	<p style="text-align:center">Haz click en el siguiente botón para iniciar tu proceso de acompañamiento.</p>

	@include('emails.calltoaction', ['label' => 'Ayuda a '.$_requesting.' aquí', 'action' => $_url_action, 'color' => $_inst_color])
@stop
