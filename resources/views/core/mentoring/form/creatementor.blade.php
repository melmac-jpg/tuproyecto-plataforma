<div class="row">
	<div class="small-12 columns">
		<section id="becoming-mentor-section" class="panel-content with-header">
			{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-mentor-profile') ) !!}
				{{-- header panel --}}
				<div class="header-becoming-a-mentor content-header-panel">
					<ul class="inline-list-grid align-center">
						<li class="has-image">
							<div id="mentor-profile-main-image" class="wrapper-image-edit image-area-drop editable-profile-circle">
								{{-- Render image template--}}
							</div>
						</li>
						<li>
							<div class="hpanel-title">
								<h5 class="thin-header white-text">Hola <span class="bold-text"><%- nombre_usuario %></span>, conviértete en mentor. <i class="mdi mdi-tie"></i></h5>
								<p class="clean-bottom text-xmd thin-text white-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vestibulum quis odio nisl. Ut augue libero, pharetra at sollicitudin eget, pellentesque in odio. Nunclibero dolor, tristique luctus tortor ac</p>
							</div>
						</li>
					</ul>
				</div>

				<div class="row">
					<div class="small-12 columns">
						<div class="row">
							<div class="small-12 columns">
								<h4 class="thin-header sky-blue-text">Experiencia profesional</h4>
								<p class="clean-bottom gray-dark-text"> ¿Qué roles ha desempeñado durante su carrera profesional? ¿Qué experiencia le gustaría compartir en una relación de mentoría? ¿De qué logros se siente más orgulloso?</p>

								<div class="input-field">
									<textarea required name="experiencia_usuario" id="experiencia_usuario" cols="50" rows="2" pattern="min_char_textarea" class="materialize-textarea validate" data-abide-validator="maxWords" data-maxlen="200"><%- experiencia_usuario %></textarea>
									<label for="experiencia_usuario">Descripción</label>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="small-12 columns">
								<h4 class="thin-header sky-blue-text">¿Cómo le gustaría ayudar?</h4>
								<p class="clean-bottom gray-dark-text">¿Qué clase de retos de negocios le interesan más? ¿Qué actividades prefiere cuando brinda consejo a otros? ¿De qué manera cree que su ayuda puede generar más valor?</p>

								<div class="input-field">
									<textarea required name="forma_ayuda_mentoria" id="forma_ayuda_mentoria" cols="50" rows="2" pattern="min_char_textarea" class="materialize-textarea validate" data-abide-validator="maxWords" data-maxlen="200"><%- forma_ayuda_mentoria %></textarea>
									<label for="forma_ayuda_mentoria">Descripción</label>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="small-6 columns">
								<div id="mentor-specialities-container" class="input-field">
									<h4 class="thin-header sky-blue-text">Especialidades (áreas de experiencia)</h4>
									<select name="codigo_especialidad" id="codigo_especialidad" class="choice-filter-specialities" placeholder="Seleccione una especialidad" data-placeholder="Seleccione una especialidad">
										<option value="" selected disabled>Seleccione una especialidad</option>
										@foreach( App\Especialidad::getSpecialties() as $key => $value)
											<option value="{{ $key }}">{{ $value }}</option>
										@endforeach
									</select>
									<div class="content-data-list content-specialities-list">
										<ul class="list-info-editing list-specialities-mentor list-highlighted text-md">
											{{-- Render views item of specialities --}}
										</ul>
									</div>
								</div>
							</div>
							<div class="small-6 columns">
								<div id="mentor-economic-sector-container" class="input-field">
									<h4 class="thin-header sky-blue-text">Sectores Económicos (industrias)</h4>
									<select name="codigo_sector_economico" id="codigo_sector_economico" class="choice-filter-economic-sector" data-placeholder="Selecciona sector económico" placeholder="Selecciona sector económico">
										<option value="" selected disabled>Seleccione sector económico</option>
										@foreach( App\SectorEconomico::getSectors() as $sector)
											<option value="{{ $sector->codigo_sector_economico }}">{{ $sector->nombre_sector_economico }}</option>
										@endforeach
									</select>
									<div class="content-data-list content-economic-sector-list">
										<ul class="list-info-editing list-economic-sector-mentor list-highlighted text-md">
											{{-- Render views item of economic-sector --}}
										</ul>
									</div>
								</div>
							</div>
						</div>
						<br>
						<div class="row">
							<div class="small-6 columns input-field">
								<h4 class="thin-header sky-blue-text">Especialidad Destacada</h4>
								<div id="mentor-specialities-container" class="input-field">
									<select name="codigo_especialidad_destaca" id="codigo_especialidad_destaca" class="choice-filter-specialities" required data-placeholder="Seleccione una especialidad" placeholder="Seleccione una especialidad">
										<option value="" selected disabled>Seleccione una especialidad</option>
										@foreach( App\Especialidad::getSpecialties() as $key => $value )
											<option value="{{ $key }}">{{ $value }}</option>
										@endforeach
									</select>
									<label>Especialidad:</label>
								</div>
							</div>
							<div class="small-6 columns">
								<div class="input-field">
									<h4 class="thin-header sky-blue-text">Nivel de desarrollo</h4>
									<p class="clean-bottom gray-dark-text">¿En qué nivel de desarrollo te gustaría apoyar más?</p>
								</div>
								<ul class="no-bullet list-separator">
									@foreach( App\EtapaProyecto::getStages() as $value)
										<li>
											<input type="checkbox" name="codigo_etapa_proyecto[]" id="codigo_etapa_proyecto_{{ $value->codigo_etapa_proyecto }}" value="{{ $value->codigo_etapa_proyecto }}" class="filled-in">
											<label for="codigo_etapa_proyecto_{{ $value->codigo_etapa_proyecto }}" >{{ $value->nombre_etapa_proyecto }}</label>
										</li>
									@endforeach
								</ul>
							</div>
						</div>

						<div class="row">
							<div class="small-12 columns save-section">
								<div id="terms-content" class="terms-content text-center">
									{!! Form::checkbox('aceptacion_terminos', 'yes', false, ['required' => 'required', 'id' => 'aceptacion_terminos']) !!}
									<label for="aceptacion_terminos" class="label-terms dark-text" data-error="Para poder utilizar nuestros servicios, debes aceptar las condiciones del servicio de {{{ ucwords( App\RegistroSesion::getInstitutionName() ) }}}.">
										Acepto los
										{!! link_to_route('terminos-mentoria', ' Términos y Políticas', [], ['target' => '_blank', 'class' => 'sky-blue-text bold-text']) !!} de
										<span>mentoría de la plataforma.</span>
									</label>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="small-12 tablet-4 medium-2 tablet-centered columns save-section">
								{!! Form::submit('Ser Mentor', ['class' => 'button small sky-blue expand btn-shadow radius']) !!}
							</div>
						</div>
					</div>
				</div>
			{!! Form::close() !!}
		</section>
	</div>
</div>
