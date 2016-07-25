
<div id="modal-base-tp" class="reveal-modal-main tiny clearfix" data-reveal>
	{{-- Title modal --}}
	<div class="title-modal-top">
		<h4 class="inner-title-modal text-center">Personas a quienes les gusta esto</h4>
	</div>
	{{-- Content modal --}}
	<div class="content-modal">
		{{-- Render Template js --}}
	</div>
	{{-- Footer modal --}}
	<div class="footer-modal hidesoft"></div>
	<a class="close content-close close-reveal-modal">&#215;</a>
</div>

{{-- Modal base Message Contact --}}
<div id="modal-base-message-tp" class="reveal-modal-main small clearfix" data-reveal>
	{{-- Title modal --}}
	<div class="title-modal-top">
		<h6 class="inner-title-modal text-center"></h6>
	</div>
	{{-- Content modal --}}
	<div class="content-modal">
		{{-- Render Template js --}}
	</div>
	{{-- Footer modal --}}
	<div class="footer-modal hidesoft"></div>
	<a class="close content-close close-reveal-modal">&#215;</a>
</div>

{{-- Modal base confirm --}}
<div id="modal-base-confirm-tp" class="reveal-modal-main xsmall dialog-confirm clearfix" data-reveal>
	{{-- Title modal --}}
	<div class="title-modal-top">
		<div class="row">
			<ul class="inline-list-grid">
				<li><h4 class="inner-title-modal text-left"></h4></li>
				<li class="has-image"><i class="right mdi mdi-alert mdi-30"></i></li>
			</ul>
		</div>
	</div>
	{{-- Content modal --}}
	<div class="content-modal">
		{{-- Render Template js --}}
	</div>
	{{-- Footer modal --}}
	<div class="footer-modal">
		<div class="row">
            <div class="small-12 medium-3 medium-offset-6 columns">
                <a href="#" class="close-reveal-modal button secondary white btn-shadow radius tiny expand">Cancelar</a>
            </div>
            <div class="small-12 medium-3 columns end">
                <a href="#" class="button white tiny btn-shadow expand radius confirm-action">Confirmar</a>
            </div>
        </div>
	</div>
</div>

{{-- Modal base create entity --}}
<div id="modal-base-create-entity" class="reveal-modal-form small clearfix" data-reveal>
	{{-- Title modal --}}
	<div class="title-modal-top">
		<h6 class="inner-title-modal text-left">
			<i class="icon-title-modal mdi mdi-lock mdi-21 vtop"></i>
			Registro de entidad
		</h6>
	</div>
	{{-- Content modal --}}
	<div class="content-modal scroll-general-v">
		<div id='content-modal-create-entity'>
			<div class="row">
				<div class="small-12 columns">
					{!! Form::open(array('route' => null, 'data-abide' => '', 'id' => 'form-create-entity')) !!}
						<div class="row">
							<div class="small-12 columns input-field">
								<select id="codigo_clase_empre_insti" name="codigo_clase_empre_insti" class="browser-default choice-select choice-filter-class" required data-placeholder="Selecciona una tipo de entidad" placeholder="Selecciona una tipo de entidad">
									<option value=""></option>
									@foreach( App\ClaseEmprendimiento::getClasses() as $value)
										<option value="{{ $value->codigo_clase_empre_insti }}">
											{{ $value->nombre_clase_emprendimiento }}
										</option>
									@endforeach
								</select>
								<label>Tipo de entidad:</label>
							</div>
						</div>
						<div class="row">
							<div class="small-12 columns">
								<div id="class-complementary-container">
									{{-- Render info complementary --}}
								</div>
							</div>
						</div>
						<div class="row">
							<div class="small-12 tablet-4 medium-3 tablet-centered columns input-field save-section">
								{!! Form::submit('Crear', ['class' => 'button small sky-blue expand btn-shadow radius']) !!}
							</div>
						</div>
					{!! Form::close() !!}
				</div>
			</div>
			{{-- Render Template js --}}
		</div>
	</div>
	{{-- Footer modal --}}
	<div class="footer-modal hidesoft"></div>
	<a class="close content-close close-reveal-modal">&#215;</a>
</div>

<div id="modal-base-material" class="reveal-modal-main tiny clearfix" data-reveal>
	{{-- Title modal --}}
	<div class="title-modal-top">
		<h4 class="inner-title-modal text-center">Personas a las que les gusta esto</h4>
	</div>
	{{-- Content modal --}}
	<div class="content-modal">
		{{-- Render Template js --}}
	</div>
	{{-- Footer modal --}}
	<div class="footer-modal hidesoft"></div>
	<a class="close content-close close-reveal-modal">&#215;</a>
</div>

{{-- Modal to confirm schedule event for adviser --}}
<div id="modal-confirm-schedule" class="modal-adviser-schedule" role="dialog">
	{{-- Content modal --}}
	<div class="content-modal"></div>
</div>

{{-- Modal create calendar event --}}
<div id="modal-create-calendar-event" class="modal-event-calendar" role="dialog">
	{{-- Content modal --}}
	<div class="content-modal"></div>
</div>

{{-- Modal login --}}
<div id="modal-login" class="reveal-modal-form {{ App\RegistroSesion::getLoginSocial() ? 'xmedium' : 'tiny' }} clearfix scroll-general-v" data-reveal>
	{{-- Content modal --}}
	<div class="content-modal {{-- scroll-general-v --}}">
		<div id="login-section" class="wrapper-signin">
			@include ('public.login.loginform')
		</div>
	</div>
	<a class="close content-close close-reveal-modal">&#215;</a>
</div>
{{-- terms policy templates  --}}
<script type="text/template" id="terms-policy-login-tpl">
	<p class="text-info clean-bottom text-center">
		<span class="light-text text-sm">Valoramos tu {!! link_to_route('privacidad', 'privacidad', [], ['class' => 'sky-blue-text', 'target' => '_blank']) !!} como si fuera la nuestra. Ante cualquier duda, nuestros {!! link_to_route('terminos', 'términos de uso', [], ['class' => 'sky-blue-text', 'target' => '_blank']) !!}.</span>
	</p>
</script>
<script type="text/template" id="terms-policy-login-check-tpl">
	<div id="terms-content" class="terms-content text-center">
		<label for="aceptacion_terminos_login" class="label-terms dark-text">
			{!! Form::checkbox('aceptacion_terminos', 'yes', false, ['required' => 'required', 'id' => 'aceptacion_terminos_login']) !!}
			Acepto los {!! link_to_route('terminos', 'Términos de Uso', [], ['target' => '_blank', 'class' => 'sky-blue-text bold-text']) !!} y
			{!! link_to_route('privacidad', 'Políticas de Privacidad', [], ['target' => '_blank', 'class' => 'sky-blue-text bold-text']) !!} de
			<span class="bold-text dark-text">{{ ucwords( App\RegistroSesion::getInstitutionName() ) }}.</span>
			<small class="error">Para poder utilizar nuestros servicios, debes aceptar las condiciones del servicio de {{ ucwords( App\RegistroSesion::getInstitutionName() ) }}.</small>
		</label>
	</div>
</script>
