@extends('layout.core.layout')

@section('title_site'){{ Lang::get('passwords.title') }}@stop
@section('meta_title'){{ Lang::get('passwords.title') }}@stop
@section('meta_description'){{ Lang::get('passwords.description') }}@stop
@section('meta_url'){{ Request::url() }}@stop

@section('content')

<div id="reset-account" class="recovery-pass wrapper-signin">
	<div class="row">
		<div class="small-12 tablet-4 tablet-centered columns">
			<div id="reset-account-content" class="inner-signin panel-info">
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
					<div class="row">
						<div class="small-12 columns">
							<div class="wrap-icon-reset-account text-center">
								<span class="reset-account-circle circle-reflex-bottom">
									<i class="mdi mdi-account-key"></i>
								</span>
							</div>

							<p class="description-info text-center text-md">Ingresa tu nueva contraseña</p>
						</div>
					</div>
					<div class="row collapse">
						<div class="small-2 columns">
					      <span class="prefix"><i class="mdi mdi-email"></i></span>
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
					      <span class="prefix"><i class="mdi mdi-lock"></i></span>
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
					      <span class="prefix"><i class="mdi mdi-lock"></i></span>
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
							{!! Form::submit('Confirmar', ['class' => 'button xmedium sky-blue expand btn-shadow radius']) !!}
						</div>
					</div>
					{!! Form::hidden('token', $token) !!}

				{!! Form::close() !!}
			</div>
		</div>
	</div>

</div>

@stop
