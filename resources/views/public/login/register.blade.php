@extends('layout.core.layout')

@section('content')
<div id="register-section" class="wrapper-signin has-bgimage">

	<div class="row">
		<div class="small-12 tablet-10 medium-9 tablet-centered columns">
			<div class="advise-login text-center">
				<span class="">Si ya te has registrado antes, </span>
				<a href="{{ URL::route('login') }}" class="button tiny sky-blue btn-lowerc btn-shadow radius bold-btn">Inicia sesión</a>
			</div>

			<div id="register-content">

				@if($institution->tipo_registro_institucion == App\Institucion::getTypeRegister('html'))
					<div class="inner-signin panel-info">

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

					</div>

				@elseif($institution->tipo_registro_institucion == App\Institucion::getTypeRegister('survey'))
					{{-- Internal custom form --}}
					<section id="survey-content" class="survey-content">
						{{-- Render survey --}}
					</section>
					@include('public.surveytemplates')
				@else
					<div class="inner-signin panel-info">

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

						{{-- Default register form --}}
						@if($institution->registro_persona  && $institution->registro_entidad)
						<div id="content-tabs-register" class="content-tabs-choice">
							<div class="row">
								<div class="small-12 tablet-11 tablet-centered columns">

									<label class="label title tabs-title text-center text-md white-text thin-text">Selecciona como deseas registrarte:</label>

									<ul class="tabs-choice-register tabs-choice tabs-route tabs-redirect" data-tab data-tab-init="is_hover:false">
										<li class="tab-title {{ $type == 'person' || !$type ? 'active' : '' }}">
											<a href="{{ URL::route('register',['type'=>'person']) }}" class="" aria-controls="content-logindefault">
												<i class="icon-tab mdi mdi-account mdi-24 vtop"></i>
												Persona
											</a>
										</li>
										<li class="tab-title {{ $type == 'entity' ? 'active' : '' }}">
											<a href="{{ URL::route('register',['type'=>'entity']) }}" class="" aria-controls="content-loginentity">
												<i class="icon-tab mdi mdi-city mdi-24 vtop"></i>
												Entidad
											</a>
										</li>
									</ul>
									<span class="circle-icon-tabs hide-for-mobile-only"><i class="mdi mdi-lock"></i></span>

								</div>
							</div>
						</div>
						@endif

						<div class="content-register-inner">

							<div class="row">
								<div class="small-12 tablet-11 tablet-centered columns">
									<div class="tabs-content">
										@if($institution->registro_entidad && $type == 'entity' || !$institution->registro_persona && $institution->registro_entidad)
											<section class="content active" id="content-loginentity">
												@include ('public.login.registerentity')
											</section>
										@else
											<section class="content active" id="content-logindefault">
												@include ('public.login.registerdefault')
											</section>
										@endif
									</div>
								</div>
							</div>

						</div>

					</div>
				@endif
			</div>

			@if($institution->modal_registro_datos)
				<div class="reveal-modal-main medium clearfix content-scroll is-fixed" data-reveal data-noclose data-openauto>
					{{-- Content modal info register --}}
					<div class="content-modal">
						{!! $institution->texto_modal_registro_datos !!}
					</div>
					{{-- Footer modal --}}
					<div class="footer-modal">
						<div class="row">
				            <div class="small-12 medium-3 medium-offset-9 columns">
				                <a href="#" class="close-reveal-modal button white-skyblue tiny btn-shadow expand radius">Aceptar</a>
				            </div>
				        </div>
					</div>
				</div>
			@endif
		</div>
	</div>
</div>
@stop
