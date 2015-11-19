@extends('layout.core.layout')

@section('title_site'){{ Lang::get('passwords.title') }}@stop
@section('meta_title'){{ Lang::get('passwords.title') }}@stop
@section('meta_description'){{ Lang::get('passwords.description') }}@stop
@section('meta_url'){{ Request::url() }}@stop

@section('content')
<div id="remind-account" class="recovery-pass wrapper-signin">
	<div class="row">
		<div class="small-12 tablet-4 tablet-centered columns">
			<div id="remind-account-content" class="inner-signin panel-info">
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
					<div class="row collapse">
						<div class="small-12 columns">

							<div class="wrap-icon-remind-account text-center">
								<span class="remind-account-circle circle-reflex-bottom">
									<i class="mdi mdi-account-key"></i>
								</span>
							</div>

							<p class="description-info text-center text-md">Introduce tu dirección de correo electrónico.</p>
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
							<small class="error text-left">Campo obligatorio.</small>
						</div>
					</div>
					<div class="row">
						<div class="small-12 columns">
							{!! Form::submit('Enviar', ['class' => 'button xmedium sky-blue expand btn-shadow radius']) !!}
						</div>
					</div>
				{!! Form::close() !!}
			</div>
		</div>
	</div>
</div>

@stop
