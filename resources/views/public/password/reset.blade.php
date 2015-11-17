@extends('layout.core.layout')

@section('title_site'){{ Lang::get('passwords.title') }}@stop
@section('meta_title'){{ Lang::get('passwords.title') }}@stop
@section('meta_description'){{ Lang::get('passwords.description') }}@stop
@section('meta_url'){{ Request::url() }}@stop

@section('content')

<div class="row recovery-pass">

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
	    @endif
		{!! Form::open(['url' => 'password/reset', 'data-abide' => '', 'class' => 'text-center']) !!}
			<fieldset>
				<legend>Ingresa tu nueva contraseña</legend>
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
						<small class="error text-left">E-mail incorrecto.</small>
					</div>
				</div>
				<div class="row collapse">
					<div class="small-2 columns">
				      <span class="prefix"><i class="fa fa-lock"></i></span>
				    </div>
					<div class="small-10 columns">
						{!! Form::password('password', array(
							'id' => 'password',
							'required' => '',
							'pattern' => 'alpha_numeric',
							'placeholder' => 'Contraseña',
						)) !!}
						<small class="error text-left">Campo obligatorio.</small>
					</div>
				</div>
				<div class="row collapse">
					<div class="small-2 columns">
				      <span class="prefix"><i class="fa fa-lock"></i></span>
				    </div>
					<div class="small-10 columns">
						{!! Form::password('password_confirmation', array(
							'required' => '',
							'pattern' => 'alpha_numeric',
							'placeholder' => 'Confirmar contraseña',
							'data-equalto' => 'password'
						)) !!}
						<small class="error text-left">La contraseña no coincide</small>
					</div>
				</div>
				<div class="row">
					<div class="small-12 columns">
						{!! Form::submit('Confirmar', array('class' => 'button small right')) !!}
					</div>
				</div>
				{!! Form::hidden('token', $token) !!}
			</fieldset>

		{!! Form::close() !!}
	</div>
</div>

@stop
