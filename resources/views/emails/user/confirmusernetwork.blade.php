@extends('emails.layout')

@section('content')
	<p>
		<img src="{{{ $_image_user }}}" alt="" style=" width: 70px; height: 70px; border-radius: 150px;"/>
		<span><a href="{{{ $_inst_url.$_url_user_action }}}">{{{ $_name_user_action }}}</a>
		{{{ Lang::get('user.mail.network.user.body') }}}</span>
		<br/>	
	</p>
	<p style="text-align:left;padding-left: 78px;">
		<a href="{{ $_inst_url.$_url_confirm}}" target="_blank" 
			style="display:inline-block; background-color:{{ $_inst_color }}; color:#FFFFFF; padding:15px 10px; text-align:center; text-decoration:none;">Aceptar contacto
		</a>
	</p>
@stop