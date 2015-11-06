@extends('emails.layout')

@section('content')
	<div>
		<p><span>{{{ Lang::get('reminders.mail.body') }}}</span></p>
		<p style="text-align:center">
			<a href="{{ $_inst_url }}/password/reset/{{ $token }}" target="_blank" 
				style="display:inline-block; background-color:{{ $_inst_color }}; color:#FFFFFF; padding:15px 10px; text-align:center; text-decoration:none">
				{{{ Lang::get('reminders.mail.view') }}}
			</a>
		</p>
		{{ Lang::get('reminders.mail.expire', ['minutes' => Config::get('auth.reminder.expire', 60)]) }}
		<p><span>{{ Lang::get('reminders.mail.alert') }}</span></p>
	</div>
@stop

