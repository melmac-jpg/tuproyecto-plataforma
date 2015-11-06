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
			style="display:inline-block;background-color:#57c5ff;color:#ffffff;padding:12px 26px;text-align:center;text-decoration:none;width:184px;font-size:21px; box-shadow: 2px 2px 11px #999;width: 184px;">
			<strong>Aceptar Conexión</strong>
		</a>
	</p>
@stop