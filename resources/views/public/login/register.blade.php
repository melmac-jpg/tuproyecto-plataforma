@extends('layout.core.layout')

@section('content')
<div id="register-section" class="wrapper-signin has-bgimage">

	<div class="row">
		<div class="small-12 columns">
			<div class="advise-login text-center">
				<span class="">Si ya te has registrado antes, </span>
				<a href="{{ URL::route('login') }}" class="button tiny sky-blue btn-lowerc btn-shadow radius bold-btn">Inicia sesión</a>
			</div>

			<div id="register-content" class="inner-signin panel-info">

				@if($institution->tipo_registro_institucion == App\Institucion::getTypeRegister('html'))
					{{-- Html redirect external forms --}}
					<div class="register-apply-inner">
						<div class="row">
							<div class="mobile-12 medium-9 tablet-10 tablet-centered columns">
								<div class="wrap-icon-confirm text-center">
									<span class="confirm-circle circle-reflex-bottom">
										<i class="mdi mdi-account-key"></i>
									</span>
								</div>

								<p class="text-center lighter-text gray-base-text">Para ser parte de <span class="sky-blue-text bold-text">{{{ ucwords( App\RegistroSesion::getInstitutionName() ) }}}</span>, debes completar un registro y recibir confirmación.</p>

								{!! $institution->contenido_registro_institucion !!}
							</div>
						</div>
					</div>

				@elseif($institution->tipo_registro_institucion == App\Institucion::getTypeRegister('survey'))
					{{-- Internal custom form --}}
					<section id="survey-content" class="survey-content">
						{{-- Render survey --}}
					</section>
					@include('public.surveytemplates')
				@else

					{{-- Default register form --}}
					
					<div class="row">
						<div class="small-12 tablet-11 tablet-centered columns">
							{{-- Alerts --}}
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

							<div class="content-register-inner">
								@if($institution->registro_persona  && $institution->registro_entidad && empty($type))
									<div class="text-center">
										<label class="label title text-center text-md lighter-text"> Selecciona como deseas registrarte</label>
									</div>
									<ul class="social-login mobile-block-grid-1 tablet-block-grid-2 list-register-social text-center">
										<li>
											<a href="{{ URL::route('register',['type'=>'person']) }}" class="button medium sky-blue expand btn-lowerc btn-shadow radius">
												Persona
											</a>
										</li>
										<li>
											<a href="{{ URL::route('register',['type'=>'entity']) }}" class="button medium sky-blue expand btn-lowerc btn-shadow radius">
												Entidad
											</a>
										</li>
									</ul>
								@endif	
								@if($institution->registro_entidad && $type == 'entity' || !$institution->registro_persona && $institution->registro_entidad)
									@include ('public.login.loginentity')
								@elseif($institution->registro_persona && $type == 'person')
									@include ('public.login.logindefault')
								@else
									@include ('public.login.logindefault')
								@endif
							</div>
						</div>
					</div>
				@endif
			</div>

			@if($institution->modal_registro_datos)
				<div id="modal-base-material" class="reveal-modal-main medium clearfix" data-reveal data-openauto>
					{{-- Content modal info register --}}
					<div class="content-modal">
						{!! $institution->texto_modal_registro_datos !!}
					</div>
					{{-- Footer modal --}}
					<div class="footer-modal">
						<div class="row">
				            <div class="small-12 medium-3 medium-offset-9 columns">
				                <a href="#" class="close-reveal-modal button white tiny btn-shadow expand radius">Aceptar</a>
				            </div>
				        </div>
					</div>
				</div>
			@endif
		</div>
	</div>
</div>
@stop
