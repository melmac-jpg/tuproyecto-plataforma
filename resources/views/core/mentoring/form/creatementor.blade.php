<div class="row">
	<div class="small-12 columns">
		<section id="becoming-mentor-section" class="panel-content with-header">
			{!! Form::open(['action' => null, 'data-abide' => '', 'id' => 'form-mentor-profile']) !!}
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
								<p class="clean-bottom text-xmd thin-text white-text">Comparte tus conocimientos, experiencia e intereses con empresarios/emprendedores para conectarte en torno a procesos de acompañamiento. Siempre tendrás la opción de aceptar o rechazar tu participación en dichos procesos.</p>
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
								<textarea required name="experiencia_usuario" id="experiencia_usuario" cols="50" rows="2" class="materialize-textarea validate" data-abide-validator="maxWords" data-maxlen="200" placeholder="Descripción"><%- experiencia_usuario %></textarea>
							</div>
						</div>

						<div class="row">
							<div class="small-12 columns">
								<h4 class="thin-header sky-blue-text">¿Cómo le gustaría ayudar?</h4>
								<p class="clean-bottom gray-dark-text">¿Qué clase de retos de negocios le interesan más? ¿Qué actividades prefiere cuando brinda consejo a otros? ¿De qué manera cree que su ayuda puede generar más valor?</p>
								<textarea required name="forma_ayuda_mentoria" id="forma_ayuda_mentoria" cols="50" rows="2" class="materialize-textarea validate" data-abide-validator="maxWords" data-maxlen="200" placeholder="Descripción"><%- forma_ayuda_mentoria %></textarea>
							</div>
						</div>

						<div class="row">
							<div class="small-6 columns">
								<div id="mentor-specialities-container" class="input-field">
									<h4 class="thin-header sky-blue-text">{!! transtp('mentoring.create.specialties') !!}</h4>
									<select name="codigo_especialidad" id="codigo_especialidad" class="choice-filter-specialities" placeholder="Seleccione una especialidad" data-placeholder="Seleccione una especialidad">
										<option value="" selected disabled>Seleccione una especialidad</option>
										@foreach( App\Especialidad::getSpecialties() as $key => $value)
											<option value="{{ $key }}">{{ $value }}</option>
										@endforeach
									</select>
									<div class="content-data-list content-specialities-list">
										<ul class="list-info-editing list-specialities-mentor list-highlighted text-md">
											{{-- Render views item of specialities id="specialities-item-mentor-tpl" --}}
										</ul>
										<div id="other-specialty">
											{{-- Render template id="other-specialty-tpl" --}}
										</div>
									</div>
								</div>
							</div>
							<div class="small-6 columns">
								<div id="mentor-economic-sector-container" class="input-field">
									<h4 class="thin-header sky-blue-text">{!! transtp('mentoring.create.sectors') !!}</h4>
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
									<select name="codigo_especialidad_destacada" id="codigo_especialidad_destacada" class="choice-filter-specialities" required data-placeholder="Seleccione una especialidad" placeholder="Seleccione una especialidad">
										<option value="" selected disabled>Seleccione una especialidad</option>
										@foreach( App\Especialidad::getSpecialties( App\Especialidad::getSpecialty('other') ) as $key => $value )
											<option value="{{ $key }}" <%- codigo_especialidad == '{{ $key }}' ? 'selected': ''%> >{{ $value }}</option>
										@endforeach
									</select>
								</div>
							</div>
							<div class="small-6 columns">
								<div class="input-field">
									<h4 class="thin-header sky-blue-text">Nivel de desarrollo</h4>
									<p class="clean-bottom gray-dark-text"> ¿En qué nivel de desarrollo te gustaría apoyar más? </p>
								</div>
								<ul class="no-bullet list-separator">
									@foreach( App\EtapaProyecto::getStages() as $value)
										<li>
											<input type="checkbox" data-abide-validator="onChecked" data-relchecks="checkbox-group" name="codigo_etapa_proyecto_{{ $value->codigo_etapa_proyecto }}" class="etapa_proyecto" id="codigo_etapa_proyecto_{{ $value->codigo_etapa_proyecto }}" value="{{ $value->codigo_etapa_proyecto }}"  <%- (_.contains(stage_mentoring, {{ $value->codigo_etapa_proyecto }}) ? 'checked' : '')%> >
											<label for="codigo_etapa_proyecto_{{ $value->codigo_etapa_proyecto }}">
												{{ $value->nombre_etapa_proyecto }}
												<span class="text-sm">{{ $value->descripcionetapa_proyecto }}</span>
											</label>
										</li>
									@endforeach
								</ul>
							</div>
						</div>
						<div class="row">
							<div class="small-6 columns input-field">
								<h4 class="thin-header sky-blue-text">Linkedin</h4>
								<input type="text" name="linkedin_usuario" id="linkedin_usuario" value="<%- linkedin_usuario %>" placeholder="https://linkedin.com" pattern="url" class="validate">
							</div>
							<div class="small-6 columns input-field">
								<h4 class="thin-header sky-blue-text">{!! transtp('mentoring.create.attached') !!}</h4>
								<section id="wrap-documents" class="">
									{{-- Render Documents --}}
								</section>
							</div>
						</div>
                        @php
                            $terms = App\TerminosCondiciones::termsAndConditions(App\TerminosCondiciones::getTypeTerms('mentoring')); 
                        @endphp 
                        @if($terms)
						<div class="row">
							<div class="small-12 columns save-section">
								<div id="terms-content" class="terms-content text-center">
									<input type="checkbox" name="aceptacion_terminos" id="aceptacion_terminos" value="" class="filled-in">
									<label for="aceptacion_terminos" class="label-terms dark-text" data-error="Para poder utilizar nuestros servicios, debes aceptar las condiciones del servicio de {{{ ucwords( App\RegistroSesion::getInstitutionName() ) }}}.">
										{!! transtp('mentoring.create.terms1') !!}
										{!! link_to_route('terminos-mentoria', ' Términos y Políticas', [], ['target' => '_blank', 'class' => 'sky-blue-text bold-text']) !!} {!! transtp('mentoring.create.terms2') !!}
									</label>
								</div>
							</div>
						</div>                      
						<div class="row">
						<p class="text-center" style="margin-top: 30px;">
							Acepto los <a href="" class="sky-blue-text">terminos</a> y <a href="" class="sky-blue-text">politicas</a> de mentoria de la plataforma
						</p>
							<div class="small-12 tablet-4 medium-2 tablet-centered columns save-section">
								{!! Form::submit('Ser Mentor', ['class' => 'btn-sm z-depth-1 radius', 'style'=>"display: block;margin:auto;"]) !!}
							</div>
							<button class="" style="display: block;margin:auto;">ser mentor</button>
						</div>
                        @endif
					</div>
				</div>
			{!! Form::close() !!}
		</section>
	</div>
</div>
