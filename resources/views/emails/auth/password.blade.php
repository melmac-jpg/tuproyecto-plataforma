@extends('emails.layout')

@section('content')

	<p>{{{ Lang::get('passwords.mail.body') }}}</p>
	
	@include('emails.calltoaction', ['label' => Lang::get('passwords.mail.view'), 'action' => "$_inst_url/password/reset/$token", 'color' => $_inst_color])                
	
	<p>{!! Lang::get('passwords.mail.alert') !!}</p>

@stop

