@extends('layout.core.layout')

@section('title_site'){{ Lang::get('passwords.title') }}@stop
@section('meta_title'){{ Lang::get('passwords.title') }}@stop
@section('meta_description'){{ Lang::get('passwords.description') }}@stop
@section('meta_url'){{ Request::url() }}@stop

@section('content')
<div id="remind-account" class="row recovery-pass">

	<div class="small-12 medium-6 medium-centered columns">
		@if($errors->any())
	        <div data-alert class="alert-box-tp alert" style="display:block">
				<i class="icon-alert"></i>
				<span>
					<ul>
					@foreach ($errors->all() as $error)
						<li>{{ $error }}</li>
					@endforeach
					</ul>
				</span>
				<a href="#" class="close">&times;</a>
			</div>
	    @elseif (Session::has('status'))
			<div data-alert class="alert-box-tp" style="display:block">
				<i class="fa fa-check"></i>
				<span>
					{{ Session::get('status') }}
				</span>
				<a href="#" class="close">&times;</a>
			</div>
		@endif

		{!! Form::open(['url' => 'password/email', 'data-abide' => '', 'class' => 'text-center']) !!}
			<fieldset>
				<legend>Recupera tu cuenta</legend>
				<div class="row collapse">
					<div class="small-10 small-offset-2 columns text-left">
						<h6 class="title-remind inst-color-invert">Introduce tu dirección de correo electrónico.</h6>
					</div>
				</div>
				<div class="row collapse">
					<div class="small-2 columns">
				      <span class="prefix"><i class="fa fa-envelope"></i></span>
				    </div>
					<div class="small-10 columns">
						{!! Form::text('correo_electronico', old('email'), array(
							'required' => '',
							'pattern' => 'email',
							'placeholder' => 'E-mail'
						)) !!}
						<small class="error text-left">Campo obligatorio.</small>
					</div>
				</div>
				<div class="row">
					<div class="small-12 columns">
						{!! Form::submit('Enviar', array('class' => 'button small right')) !!}
					</div>
				</div>
			</fieldset>
		{!! Form::close() !!}
	</div>

</div>

@stop
