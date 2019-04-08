@extends('emails.layout')

@section('content')

	<p style="text-align:center">
		El usuario {{ $_owner_mail }} creó {{ $_title }} 
	</p>

	@include('emails.calltoaction', ['label' => 'Ver proceso', 'action' => "$url_discusion", 'color' => $_inst_color])
@stop
