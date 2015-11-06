@extends('emails.layout')

@section('content')
	<p>
		@if($owner)
			<span>{{{ Lang::get('mentoring.mail.body.owner') }}}</span>
		@else
			<a href="{{{ $_inst_url.$_url_user_action }}}">{{{ $_name_user_action }}}</a>
			<span>{{{ Lang::get('mentoring.mail.body') }}}</span>
		@endif	
		<i>{{{ $descripcion_asesoria }}}</i>.
	</p>
	<p>
  		<a href="{{{ $_inst_url.$url_asesoria }}}" target="_blank">{{{ Lang::get('mentoring.mail.view') }}}</a>
	</p>
@stop
