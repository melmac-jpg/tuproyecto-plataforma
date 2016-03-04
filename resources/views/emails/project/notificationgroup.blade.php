@extends('emails.layout')

@section('content')
	<p>
		<a href="{{{ $_inst_url.$_url_user_action }}}">{{{ $_name_user_action }}}</a>
		<span>{{{ Lang::get('project.mail.group.project.body') }}} <a href="{{{ $_inst_url.$url_proyecto }}}" target="_blank">{{{$nombre_proyecto}}}</a></span>
		<br/><span>{!! $invitation !!}</span>	
		<br/><span>{{{ $rol }}}</span>
		<br/><span>{{{ $confirm }}}</span>
		
		<p style="text-align:center">
			<a href="{{ $_inst_url.$_url_confirm}}" target="_blank" 
				style="display:inline-block; background-color:{{ $_inst_color }}; color:#FFFFFF; padding:15px 10px; text-align:center; text-decoration:none">
				Confirmar
			</a>
		</p>	
	</p>
@stop
