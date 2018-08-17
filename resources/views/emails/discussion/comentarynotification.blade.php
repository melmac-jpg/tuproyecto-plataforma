@extends('emails.layout')

@section('content')

	<p style="text-align:center">
		{{{ transtp('mentoring.comment.notification') }}}
	</p>

	@include('emails.calltoaction', ['label' => 'Ver proceso', 'action' => "$url_discusion", 'color' => $_inst_color])
@stop
