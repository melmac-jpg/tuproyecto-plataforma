@extends('emails.layout')

@section('content')
	<div>
		<p style="text-align:center">Bienvenido</p>
		<p><span>{{{ trans('user.mail.welcome') }}}</span></p>
		<p align="justify"><span>{!! $body !!}</span></p>
		<p style="text-align:center">
			<a href="{{ $_inst_url }}{{$_url_action}}" target="_blank"
				style="display:inline-block; background-color:{{ $_inst_color }}; color:#FFFFFF; padding:15px 10px; text-align:center; text-decoration:none">
				{{{ trans('app.confirm.mail.confirm') }}}
			</a>
		</p>
	</div>
@stop
