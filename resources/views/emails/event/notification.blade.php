@extends('emails.layout')

@section('content')
<p>
	<p style="text-align:center">
		<span>{{{ Lang::get('event.mail.participate.body', ['institucion'=>$_inst_name,'event' => $_event_name]) }}}</span>
	</p>
	<p style="text-align:center">
		<a href="{{$_url_action}}" target="_blank"
			style="display:inline-block; background-color:{{ $_inst_color }}; color:#FFFFFF; padding:15px 10px; text-align:center; text-decoration:none">
			Ver Evento
		</a>
	</p>
	@if ($_url_meet)
		<p style="text-align:center">
			{{ transtp('event.textMeet') }}<br><br>
			<a href="{{$_url_meet}}" target="_blank"
			style="display:inline-block; background-color:{{ $_inst_color }}; color:#FFFFFF; padding:15px 10px; text-align:center; text-decoration:none">
				Ir a la reunion
			</a>
		</p>
	@endif
</p>
@stop
