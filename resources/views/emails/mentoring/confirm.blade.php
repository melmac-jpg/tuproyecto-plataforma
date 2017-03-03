@extends('emails.layout')

@section('content')
	<p>
		<a href="{{{ $_inst_url.$_url_user_action }}}">{{{ $_name_user_action }}}</a>
		<span>{{{ Lang::get('mentoring.mail.confirm.body') }}} 
		<br>
		 	{{{ Lang::get('mentoring.mail.body.time.start') }}} 
			{{{$date_start}}}
		<br>	
		 	{{{ Lang::get('mentoring.mail.body.time.end') }}} 
			{{{$date_end}}}
		<br>	  
			{{{ Lang::get('mentoring.mail.body.time.zone') }}}
		<br>
			{{{ Lang::get('mentoring.mail.body.site') }}} 
		  	{{{$lugar_evento}}}
	</p>
@stop
