{{-- template survey form base --}}
<script type="text/template" id="wrapper-main-survey-tpl">
	<div class="row">
		<div class="small-12 columns">
			<div id="content-form-survey">
				{!! Form::open(array('route' => null, 'data-abide' => '', 'id' => 'form-survey-base')) !!}
					<div class="row">
						<div class="small-12 columns">
							<div class="panel-content with-title content-detail-survey">
								<ul class="title-panel inline-list-grid align-center no-spacing white-text" style="<%- color_encuesta ? 'color:'+ color_encuesta +';' : '' %><%- color_fondo_encuesta ? 'background-color:'+ color_fondo_encuesta +';' : '' %>">
									<li class="short-col"><i class="mdi mdi-pencil-box-outline mdi-36 vcenter icon-title"></i></li>
									<li>
										<h4 class="bold-header clean-header"><%- nombre_encuesta %></h4>
									</li>
									<li class="short-col wrap-progress-indicator">
										{{-- render percentage progress template:#survey-progress-indicator-tpl --}}
									</li>
								</ul>
								<% if(descripcion_encuesta) { %>
									<div class="gray-dark-text description-survey"><%= descripcion_encuesta %></div>
								<% } %>
							</div>
							<div class="completed-survey">
								{{-- Render completed message --}}
							</div>
							<div id="content-asked-questions" class="content-panels">
								{{-- render question item --}}
							</div>
							<div class="buttons-action-survey hidesoft">
								<div class="row">
									<div class="small-12 columns text-right">
										<ul class="inline-list-items">
											<% if(preguardado_encuesta) { %>
												<li>
													<button id="continue-after" class="button xsmall sky-blue btn-shadow radius btn-resetc btn-continue-after">Guardar y continuar después</button>
												</li>
											<% } %>
											<% if(cancelar_encuesta) { %>
												<li>
													<a href="<%= window.Misc.urlFull( Route.route( 'encuesta.cancelar', {'encuesta': codigo_encuesta, 'program': dataFilter.program ? dataFilter.program : '' }) )%>" title="{{ transtp('programs.cancelregistration') }}" class="button xsmall white btn-shadow radius cancel-survey-action btn-resetc">{{ transtp('programs.cancelregistration') }}</a>
												</li>
											<% } %>
											<li>
												<button type="button" class="page-prev-survey button xsmall white-skyblue btn-shadow radius">Anterior</button>
											</li>
											<li>
												<button class="page-next-survey button xsmall sky-blue btn-shadow radius" area-text="<%- label_finalizar ? label_finalizar : 'Finalizar' %>" type="submit">{{ transtp('forms.nextpage') }}</button>
											</li>
										</ul>
									</div>
								</div>
							</div>
						</div>
					</div>
				{!! Form::close() !!}
			</div>
		</div>
	</div>

	{{-- image upload modal survey --}}
	<div id="modal-image-survey" class="reveal-modal-main xmedium clearfix" data-reveal >
		{{-- Title modal --}}
		{!! Form::open(array('url' => null, 'method' => 'POST', 'id' => 'form-survey-image-crop'))  !!}
			<div class="title-modal-top">
				<h3 class="inner-title-modal text-center">Agrega una imagen</h3>
			</div>
			{{-- Content modal --}}
			<div class="content-modal">
				<div class="row">
					<div class="tablet-6 columns">
						<label class="label-terms">Ajustar imagen</label>
						<div id="uploader-image-survey" class="uploader-survey uploader-image"></div>
					</div>
					<div class="tablet-6 columns">
						<label class="label-terms">Vista previa</label>
						<span class="text-xmd light-text">Tamaño real de la imagen <span class="image-size-real">(770px Por 460px)</span></span>
					</div>
				</div>
				<div class="row">
					<div class="tablet-6 columns">
						<div id="image-crop-survey" class="crop-survey-img">
							<img id="image-survey-tocrop" src="" class="image-to-crop" onerror="if (this.src != '{{ config('tuproyecto.no_image') }}') this.src = '{{ config('tuproyecto.no_image') }}';" />
						</div>

						<input type="hidden" id="crop_type" name="crop_type" />
						<input type="hidden" id="file_name" name="file_name" />
						<input type="hidden" id="file_type" name="file_type" />
						<input type="hidden" class="crop-x" name="x" />
						<input type="hidden" class="crop-y" name="y" />
						<input type="hidden" class="crop-w" name="w" />
						<input type="hidden" class="crop-h" name="h" />
					</div>
					<div class="tablet-6 columns">
						<div id="preview-survey-question" class="crop-preview-img">
							<img id="survey-preview-tocrop" src="" onerror="if (this.src != '{{ config('tuproyecto.no_image') }}') this.src = '{{ config('tuproyecto.no_image') }}';" />
						</div>
					</div>
				</div>
			</div>
			{{-- Footer modal --}}
			<div class="footer-modal">
				<div class="row">
					<div class="tablet-3 tablet-offset-6 columns end">
						<a href="#" class="close-reveal-modal button small expand white btn-shadow radius">Cancelar</a>
					</div>
					<div class="tablet-3 columns">
						<button type="submit" class="button small sky-blue expand btn-shadow radius">Confirmar</button>
					</div>
				</div>
			</div>
		{!! Form::close() !!}
		<a class="close close-reveal-modal">&#215;</a>
	</div>
</script>
{{-- template review survey --}}
<script type="text/template" id="survey-review-tpl">
	<div class="row">
		<div class="small-12 columns">
			<div id="content-review-survey">
				<div class="wrap-pagination">
					<!-- Render Pagination-->
				</div>
				<div class="panel-content with-title content-review-survey">
					<h4 class="title-panel white-text bold-header" style="<%- color_encuesta ? 'color:'+ color_encuesta +';' : '' %><%- color_fondo_encuesta ? 'background-color:'+ color_fondo_encuesta +';' : '' %>">
						<i class="mdi mdi-pencil-box-outline mdi-36 vcenter icon-title"></i>
						<%- nombre_encuesta %>
					</h4>
					<% if(descripcion_encuesta) { %>
						<div class="gray-dark-text description-survey"><%= descripcion_encuesta %></div>
					<% } %>
				</div>
				<div id="content-asked-questions" class="content-panels">
					{{-- render question item --}}
				</div>
				<div class="wrap-pagination">
					<!-- Render Pagination-->
				</div>
			</div>
		</div>
	</div>
</script>

{{-- wrapper group questions survey --}}
<script type="text/template" id="survey-wrapper-questions-tpl">
	<div id="grouping-survey-<%- codigo_grupo_pregunta_encuesta %>" class="grouping-survey-questions panel-item">
		<div class="title-panel">
			<h4 class="dark-text heavy-header <%- !desc_grupo_pregunta_encuesta ? 'clean-header' : '' %>"><%- nombre_grupo_pregunta_encuesta %></h4>
			<% if(desc_grupo_pregunta_encuesta) { %>
				<p class="gray-dark-text text-md"><%= desc_grupo_pregunta_encuesta %></p>
			<% } %>
		</div>
	</div>
</script>
{{-- success message --}}
<script type="text/template" id="survey-alert-box-tpl">
	<div class="row">
		<div class="small-12 columns">
			<div class="panel">
				<%= message %>
			</div>
		</div>
	</div>
</script>
{{-- percentage advance indicator --}}
<script type="text/template" id="survey-progress-indicator-tpl">
	<div class="survey-progress-indicator">
		<p class="normal-text text-sm white-text text-right">
			<% if(tipo_porcentaje_avance === 1) { %>
				<%- window.formatMessage('survey/message_advance_by_pages', { count: currentPage-1, total: lastPage }) %>
			<% }else{ %>
				<%- window.formatMessage('survey/message_advance_by_questions', { count: total_respuestas_padre, total: total_preguntas_padre }) %>
			<% } %>
		</p>
		<div class="progress-bar round">
			<span class="meter" style="width:<%- percentage+'%' %>"></span>
		</div>
	</div>
</script>
{{-- invalid data message --}}
<script type="text/template" id="survey-invalid-message-tpl">
	Por favor corrige todos los campos requeridos e intenta nuevamente.
</script>
{{-- cancel message --}}
<script type="text/template" id="survey-cancel-message-tpl">
	<p>¿Está seguro de cancelar la postulación en esta convocatoria?</p>
</script>

{{-- --------------------- type of questions ----------------------- --}}
{{-- open question survey --}}
<script type="text/template" id="survey-open-question-tpl">
	<% if(!opcional_pregunta_encuesta && tipo_campo_pregunta != window._tp.typeQuestionField['agree_terms'] && !review) { %>
		<em class="required-msg thin-text gray-light-text text-xmd"><span class="alert-text">*</span> Pregunta obligatoria</em>
	<% } %>
	<div class="title-question-survey">
		<span class="pos-question-survey"><%- numero_pregunta_encuesta ? numero_pregunta_encuesta +'.' : '' %></span>
		<%= texto_pregunta_encuesta %>
	</div>
	<% if(texto_opcional_pregunta) { %>
		<p class="text-xmd gray-dark-text thin-text"><%- texto_opcional_pregunta %></p>
	<% } %>
	{{-- review answer --}}
	<% if(review) { %>
		<% if(!_.isNull(respuesta) && !_.isUndefined(respuesta)) { %>
			<div class="row">
				<div class="small-12 columns">
					<% if(tipo_campo_pregunta == window._tp.typeQuestionField['cities']) { %>

						@foreach( App\Ciudad::getCities() as $city)
							<% if(respuesta == '{{ $city->key }}') { %>
								<p class="text-md">{{ $city->value }}</p>
							<% } %>
						@endforeach

					<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['date'] || tipo_campo_pregunta == window._tp.typeQuestionField['before_date']) { %>

						<p class="text-md"><%- window.moment(respuesta).format('YYYY-MM-DD') %></p>

					<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['number_format']) { %>

						<p class="text-md"><%- Globalize.formatNumber(parseFloat(respuesta)) %></p>

					<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['ciiu']) { %>

						@foreach( App\SectorInteres::getInterests() as $interest )
							<% if(respuesta == '{{ $interest->codigo_sector_interes }}') { %>
								<p class="text-md">{{ $interest->codigo_sector_interes.' - '.$interest->nombre_sector_interes }}</p>
							<% } %>
						@endforeach

					<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['education_level']) { %>

						@foreach( App\NivelEducacion::getLevels() as $level )
							<% if(respuesta == '{{ $level->codigo_nivel_educacion }}') { %>
								<p class="text-md">{{ $level->nombre_nivel_educacion }}</p>
							<% } %>
						@endforeach

					<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['economic_sector']) { %>

						@foreach( App\SectorEconomico::getSectors() as $sector )
							<% if(respuesta == '{{ $sector->codigo_sector_economico }}') { %>
								<p class="text-md">{{ $sector->nombre_sector_economico }}</p>
							<% } %>
						@endforeach

					<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['currency'] || tipo_campo_pregunta == window._tp.typeQuestionField['negative_currency']) { %>

						<p class="text-md"><%- Globalize.formatCurrency(parseFloat(respuesta), sigla_moneda || 'COP', {style: "symbol", minimumFractionDigits: 0, maximumFractionDigits: 2}) %></p>

					<% } else { %>
						<p class="text-md"><%- respuesta %></p>
					<% } %>
				</div>
			</div>
		<% } %>
	<% }else { %>
		<div class="row">
			<div class="small-12 columns">
				<% if( !tipo_campo_pregunta || !_.contains(['full_year','longText','cities','pass_confirm','agree_terms','date','before_date','number_format', 'ciiu', 'education_level', 'economic_sector', 'currency', 'negative_currency', 'phone', 'integer', 'identification'], _.findKey(window._tp.typeQuestionField, function(type){return type == tipo_campo_pregunta;})) ) { %>

					<div class="row">
						<div class="tablet-6 medium-5 columns end input-field">
							<input type="text" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="<%- respuesta %>" placeholder="Escribe tu respuesta..." <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? '' : '' %><%- tipo_campo_pregunta == window._tp.typeQuestionField['singleText'] ? 'maxLength' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> <%- tipo_campo_pregunta == window._tp.typeQuestionField['singleText'] ? (longitud_pregunta_encuesta ? 'length='+longitud_pregunta_encuesta : 'length=200') : '' %> pattern="<%- _.findKey(window._tp.typeQuestionField, function (validate) { return validate == tipo_campo_pregunta; }) || '' %>" class="<%- _.findKey(window._tp.typeQuestionField, function (validate) { return validate == tipo_campo_pregunta; }) || '' %>" maxlength="<%- longitud_pregunta_encuesta ? longitud_pregunta_encuesta : 200 %>" >
						</div>
					</div>

				<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['full_year']) { %>

					<div class="row">
						<div class="tablet-2 medium-1 columns end input-field">
							<input type="text" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="<%- respuesta %>" placeholder="YYYY" <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? '' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> pattern="full_year" class="full_year" maxlength="4" >
						</div>
					</div>

				<% }else if(tipo_campo_pregunta == window._tp.typeQuestionField['longText']) { %>

					<div class="row">
						<div class="small-12 columns input-field">
							<textarea name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" placeholder="Escribe tu respuesta..." <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="maxWords<%- pregunta_padre ? '' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> data-maxlen="<%- longitud_pregunta_encuesta ? longitud_pregunta_encuesta : '200' %>" pattern="longText" class="materialize-textarea"><%- respuesta %></textarea>
						</div>
					</div>

				<% }else if(tipo_campo_pregunta == window._tp.typeQuestionField['cities']) { %>

					<div class="row">
						<div class="tablet-6 medium-5 columns end input-field">
							<select name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" class="choice-select browser-default" <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-placeholder="Seleccione una ubicación" placeholder="Seleccione una ubicación">
								<option value=""></option>
								@foreach( App\Ciudad::getCities() as $city)
									<option value="{{ $city->key }}" <%- respuesta == '{{ $city->key }}' ? 'selected': ''%> >{{ $city->value }}</option>
								@endforeach
							</select>
						</div>
					</div>

				<% }else if(tipo_campo_pregunta == window._tp.typeQuestionField['pass_confirm']) { %>

					<div class="row">
						<div class="small-12 tablet-5 medium-4 columns input-field">
							<input type="password" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="" <%- !opcional_pregunta_encuesta ? 'required' : '' %> pattern="alpha_num_dash" class="validate">
							<label for="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" data-error="La clave solo acepta caracteres alfanuméricos sin acentos, ni caracteres extraños.">Contraseña</label>
						</div>
						<div class="small-12 tablet-5 medium-4 columns end input-field">
							<input type="password" value="" data-equalto="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" <%- !opcional_pregunta_encuesta ? 'required' : '' %> pattern="alpha_num_dash" class="validate">
							<label for="" data-error="Las claves no coinciden">Confirmar contraseña</label>
						</div>
					</div>

				<% }else if(tipo_campo_pregunta == window._tp.typeQuestionField['agree_terms']) { %>

					<div class="row">
						<div class="small-12 columns">
							<div id="terms-content" class="terms-content text-center">
								<input type="checkbox" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="yes" <%- !opcional_pregunta_encuesta ? 'required' : '' %> class="validate" >
								<label for="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" class="label-terms dark-text" data-error="Para poder utilizar nuestros servicios, debes aceptar las condiciones del servicio de {{{ ucwords( App\RegistroSesion::getInstitutionName() ) }}}.">
									Acepto los {!! link_to_route('terminos', 'Términos de Uso', [], ['target' => '_blank', 'class' => 'sky-blue-text bold-text']) !!} y
									{!! link_to_route('privacidad', 'Políticas de Privacidad', [], ['target' => '_blank', 'class' => 'sky-blue-text bold-text']) !!} de
									<span class="bold-text dark-text">{{{ ucwords( App\RegistroSesion::getInstitutionName() ) }}}.</span>
								</label>
							</div>
						</div>
					</div>
				<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['date'] || tipo_campo_pregunta == window._tp.typeQuestionField['before_date']) { %>
					<div class="row">
						<div class="tablet-3 medium-2 columns end input-field">
							<input type="text" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="<%- respuesta %>" placeholder="Escribe tu respuesta..." <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? 'requiredOf' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> <%- !opcional_pregunta_encuesta ? 'pattern=date' : '' %> class="<%- tipo_campo_pregunta == window._tp.typeQuestionField['before_date'] ? 'datebeforepk' : 'datepk'%>" >
						</div>
					</div>
				<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['number_format']) { %>
					<div class="row">
						<div class="tablet-3 medium-2 columns end input-field">
							<input type="text" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="<%- !_.isEmpty(respuesta) || _.isNumber(respuesta) ? respuesta : 0 %>" placeholder="" <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? 'requiredOf' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> pattern="<%- _.findKey(window._tp.typeQuestionField, function (validate) { return validate == tipo_campo_pregunta; }) || '' %>" class="number-mask" <%- longitud_pregunta_encuesta ? 'length='+longitud_pregunta_encuesta : '' %> <%- longitud_pregunta_encuesta ? 'maxlength='+longitud_pregunta_encuesta : '' %>>
						</div>
					</div>
				<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['ciiu']) { %>
					<div class="row">
						<div class="tablet-10 medium-8 columns end input-field">
							<select name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" class="choice-select browser-default" <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-placeholder="Seleccione actividad económica" placeholder="Seleccione actividad económica">
								<option value=""></option>
								@foreach( App\SectorInteres::getInterests() as $interest)
									<option value="{{ $interest->codigo_sector_interes }}" <%- respuesta == '{{ $interest->codigo_sector_interes }}' ? 'selected': ''%>>{{ $interest->codigo_sector_interes.' - '.$interest->nombre_sector_interes }}</option>
								@endforeach
							</select>
						</div>
					</div>
				<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['education_level']) { %>
					<div class="row">
						<div class="tablet-6 medium-5 columns end input-field">
							<select name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" class="choice-select browser-default" <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-placeholder="Seleccione nivel de educación" placeholder="Seleccione nivel de educación">
								<option value=""></option>
								@foreach( App\NivelEducacion::getLevels() as $level)
									<option value="{{ $level->codigo_nivel_educacion }}" <%- respuesta == '{{ $level->codigo_nivel_educacion }}' ? 'selected': ''%>>{{ $level->nombre_nivel_educacion }}</option>
								@endforeach
							</select>
						</div>
					</div>
				<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['economic_sector']) { %>
					<div class="row">
						<div class="tablet-10 medium-8 columns end input-field">
							<select name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" class="choice-select browser-default" <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-placeholder="Seleccione sector económico" placeholder="Seleccione sector económico">
								<option value=""></option>
								@foreach( App\SectorEconomico::getSectors() as $sector)
									<option value="{{ $sector->codigo_sector_economico }}" <%- respuesta == '{{ $sector->codigo_sector_economico }}' ? 'selected': ''%>>{{ $sector->nombre_sector_economico }}</option>
								@endforeach
							</select>
						</div>
					</div>
				<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['currency'] || tipo_campo_pregunta == window._tp.typeQuestionField['negative_currency']) { %>
					<div class="row">
						<div class="tablet-3 medium-2 columns end input-field">
							<% var maskNegative = tipo_campo_pregunta == window._tp.typeQuestionField['negative_currency'] ? 'ncurrencyMasks' : 'currencyMasks'; %>

							<input type="text" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="<%- !_.isEmpty(respuesta) || _.isNumber(respuesta) ? respuesta : 0 %>" placeholder="" <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? 'requiredOf' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> class="<%- sigla_moneda ? window._tp[maskNegative][sigla_moneda.toLowerCase()] : window._tp[maskNegative]['cop'] %>" >
						</div>
					</div>
				<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['phone']) { %>
					<div class="row">
						<div class="tablet-6 medium-5 columns end input-field">
							<input type="text" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="<%- !_.isEmpty(respuesta) || _.isNumber(respuesta) ? respuesta : '' %>" placeholder="Escribe tu respuesta..." <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? 'requiredOf' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> class="phone-mask-co" >
						</div>
					</div>
				<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['integer']) { %>
					<div class="row">
						<div class="tablet-3 medium-2 columns end input-field">
							<input type="text" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="<%- !_.isEmpty(respuesta) || _.isNumber(respuesta) ? respuesta : 0 %>" placeholder="" <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? 'requiredOf' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> pattern="<%- _.findKey(window._tp.typeQuestionField, function (validate) { return validate == tipo_campo_pregunta; }) || '' %>" class="integer-mask" <%- longitud_pregunta_encuesta ? 'length='+longitud_pregunta_encuesta : '' %> <%- longitud_pregunta_encuesta ? 'maxlength='+longitud_pregunta_encuesta : '' %>>
						</div>
					</div>
				<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['identification']) { %>

					<div class="row">
						<div class="tablet-3 medium-2 columns end input-field">
							<input type="text" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="<%- respuesta %>" placeholder="Escribe tu respuesta..." <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? 'requiredOf' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> pattern="" class="indetification-mask" <%- longitud_pregunta_encuesta ? 'length='+longitud_pregunta_encuesta : '' %> <%- longitud_pregunta_encuesta ? 'maxlength='+longitud_pregunta_encuesta : '' %>>
						</div>
					</div>

				<% } %>
			</div>
		</div>
	<% } %>
</script>

{{-- single answer survey --}}
<script type="text/template" id="survey-single-answer-tpl">
	<% if(!opcional_pregunta_encuesta && !review) { %>
		<em class="required-msg thin-text gray-light-text text-xmd"><span class="alert-text">*</span> Pregunta obligatoria</em>
	<% } %>
	<div class="title-question-survey">
		<span class="pos-question-survey"><%- numero_pregunta_encuesta ? numero_pregunta_encuesta +'.' : '' %></span>
		<%= texto_pregunta_encuesta %>
	</div>
	<% if(texto_opcional_pregunta) { %>
		<p class="text-xmd gray-dark-text thin-text"><%- texto_opcional_pregunta %></p>
	<% } %>
	{{-- review answer --}}
	<% if(review) { %>
		<% if(!_.isNull(respuesta) && !_.isUndefined(respuesta)) { %>
			<div class="row">
				<div class="small-12 columns">
					<ul class="disc">
						<% _.chain(opciones).filter(function(option) { return respuesta == option.codigo_opcion_encuesta; }).each(function (option) { %>
							<li><span class="text-md"><%- option.texto_opcion_encuesta %></span></li>
						<% }) %>
					</ul>
				</div>
			</div>
		<% } %>
	<% }else if(tipo_campo_pregunta == window._tp.typeQuestionField['select']) { %>
		<div class="row">
			<div class="tablet-6 medium-5 columns end input-field">
				<select name="pregunta_<%- codigo_pregunta_encuesta %>_opcion" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" data-placeholder="Selecciona tu respuesta..." placeholder="Selecciona tu respuesta..." <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? ' requiredOf' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> class="choice-select browser-default" >
					<option value=""></option>
					<% _.each(opciones, function (option) { %>
						<option value="<%- option.codigo_opcion_encuesta %>" <%- _.isArray(respuesta) ? (_.contains(respuesta, option.codigo_opcion_encuesta) ? 'selected' : '') : (respuesta == option.codigo_opcion_encuesta ? 'selected' : '')%> id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>" ><%- option.texto_opcion_encuesta %></option>
					<% }) %>
				</select>
			</div>
		</div>
	<% } else { %>
		<div class="row">
			<div class="small-12 columns">
				<ul class="list-checked-survey no-bullet">
					<% _.each(opciones, function(option) { %>
						<li>
							<input type="radio" name="pregunta_<%- codigo_pregunta_encuesta %>_opcion" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>" value="<%- option.codigo_opcion_encuesta %>" <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? 'requiredOf' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> <%- respuesta == option.codigo_opcion_encuesta ? 'checked' : '' %> class="with-gap" >
							<label for="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>"><%- option.texto_opcion_encuesta %></label>
						</li>
					<% }) %>
				</ul>
			</div>
		</div>
	<% } %>
</script>

{{-- multiple answer survey --}}
<script type="text/template" id="surver-multiple-answer-tpl">
	<% if(!opcional_pregunta_encuesta && !review) { %>
		<em class="required-msg thin-text gray-light-text text-xmd"><span class="alert-text">*</span> Pregunta obligatoria</em>
	<% } %>
	<div class="title-question-survey">
		<span class="pos-question-survey"><%- numero_pregunta_encuesta ? numero_pregunta_encuesta +'.' : '' %></span>
		<%= texto_pregunta_encuesta %>
	</div>
	<% if(texto_opcional_pregunta) { %>
		<p class="text-xmd gray-dark-text thin-text"><%- texto_opcional_pregunta %></p>
	<% } %>
	{{-- review answer --}}
	<% if(review) { %>
		<% if(!_.isNull(respuesta) && !_.isUndefined(respuesta)) { %>
			<div class="row">
				<div class="small-12 columns">
					<ul class="disc">
						<% _.chain(opciones).filter(function(option) { return _.isArray(respuesta) ? _.contains(respuesta, option.codigo_opcion_encuesta) : (respuesta == option.codigo_opcion_encuesta); }).each(function (option) { %>
							<li><span class="text-md"><%- option.texto_opcion_encuesta %></span></li>
						<% }) %>
					</ul>
				</div>
			</div>
		<% } %>
	<% }else if(tipo_campo_pregunta == window._tp.typeQuestionField['select']) { %>
		<div class="row">
			<div class="tablet-6 medium-5 columns end input-field">
				<select name="pregunta_<%- codigo_pregunta_encuesta %>_opcion" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" data-placeholder="Selecciona tu respuesta..." placeholder="Selecciona tu respuesta..." <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? ' requiredOf' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> multiple class="choice-select browser-default" >
					<option value=""></option>
					<% _.each(opciones, function (option) {	%>
						<option value="<%- option.codigo_opcion_encuesta %>" <%- _.isArray(respuesta) ? (_.contains(respuesta, option.codigo_opcion_encuesta) ? 'selected' : '') : (respuesta == option.codigo_opcion_encuesta ? 'selected' : '')%> id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>" ><%- option.texto_opcion_encuesta %></option>
					<% }) %>
				</select>
			</div>
		</div>
	<% }else { %>
		<div class="row">
			<div class="small-12 columns">
				<ul class="list-checked-survey no-bullet">
					<% _.each(opciones, function (option) { %>
						<li>
							<input type="checkbox" name="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>" value="<%- option.codigo_opcion_encuesta %>" data-abide-validator="<%- !opcional_pregunta_encuesta ? 'onChecked' : '' %><%- pregunta_padre ? ' requiredOf' : '' %>" data-relchecks="pregunta_<%- codigo_pregunta_encuesta %>_opcion" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> <%- _.isArray(respuesta) ? (_.contains(respuesta, option.codigo_opcion_encuesta) ? 'checked' : '') : (respuesta == option.codigo_opcion_encuesta ? 'checked' : '') %> class="filled-in" >
							<label for="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>"><%- option.texto_opcion_encuesta %></label>
						</li>
					<% }) %>
				</ul>
			</div>
		</div>
	<% } %>
</script>

{{-- uploader question survey --}}
<script type="text/template" id="survey-upload-question-tpl">
	<% if(!opcional_pregunta_encuesta && !review ) { %>
		<em class="required-msg thin-text gray-light-text text-xmd"><span class="alert-text">*</span> Pregunta obligatoria</em>
	<% } %>
	<div class="title-question-survey">
		<span class="pos-question-survey"><%- numero_pregunta_encuesta ? numero_pregunta_encuesta +'.' : '' %></span>
		<%= texto_pregunta_encuesta %>
		<% if(tipo_campo_pregunta == window._tp.typeQuestionField['image'] && !review) { %>
			<a href="#" title="Cargar imagen" class="upload-image-survey-question text-md sky-blue-text">Cargar Imagen</a>
		<% } %>
	</div>
	<% if(texto_opcional_pregunta) { %>
		<p class="text-xmd gray-dark-text thin-text"><%- texto_opcional_pregunta %></p>
	<% } %>
	{{-- review answer --}}
	<% if(review) { %>
		<% if(!_.isNull(respuesta) && !_.isUndefined(respuesta)) { %>
			<div class="row">
				<div class="tablet-6 medium-5 columns end">
					<% if(tipo_campo_pregunta == window._tp.typeQuestionField['image']){ %>
						<img id="image-thumb-<%- codigo_pregunta_encuesta %>" src="<%- respuesta %>" onerror="if (this.src != '{{ config('tuproyecto.no_image') }}') this.src = '{{ config('tuproyecto.no_image') }}';" >
					<% }else if(tipo_campo_pregunta == window._tp.typeQuestionField['attachment']){ %>
						<a href="<%- respuesta %>" title=""><%- respuesta %></a>
					<% } %>
				</div>
			</div>
		<% } %>
	<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['image']) { %>
		<div class="row">
			<div class="small-12 columns">
				<div class="row">
					<div class="tablet-6 medium-5 columns end">
						<div class="wrapper-image-survey wrapper-image-edit image-area-drop">
							<img id="image-thumb-<%- codigo_pregunta_encuesta %>" src="<%- respuesta %>" class="thumbnail-image-survey item-thumb" onerror="if (this.src != '{{ config('tuproyecto.no_image') }}') this.src = '{{ config('tuproyecto.no_image') }}';" >
							<button class="upload-image-survey-question edit-photo <%- window.Misc.isUrl(respuesta) ? 'change-photo' : '' %> small">
								<div class="edit-photo-content">
									<i class="mdi mdi-camera mdi-24 vcenter"></i>
									<span>Añadir una Imagen</span>
									<span class="editing-photo-message">Cambiar Imagen</span>
								</div>
							</button>
						</div>
						<input type="hidden" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="<%- respuesta %>" <%- !opcional_pregunta_encuesta ? 'required' : '' %> class="validate" >
						<label for="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" data-error="Carga una imagen"></label>
					</div>
				</div>
			</div>
		</div>
	<% } else if(tipo_campo_pregunta == window._tp.typeQuestionField['attachment']) { %>
		<div class="row">
			<div class="small-12 columns">
				<div class="row">
					<div class="tablet-10 medium-9 tablet-centered columns">
						<div id="attach-file-survey" class="uploader-attachments"></div>
						<input type="hidden" name="pregunta_<%- codigo_pregunta_encuesta %>_validate" value="" data-abide-validator="<%- !opcional_pregunta_encuesta ? 'oneDataMinimun' : '' %>" <%- !opcional_pregunta_encuesta ? 'data-reldata=pregunta_'+ codigo_pregunta_encuesta : '' %>>
					</div>
				</div>
			</div>
		</div>
	<% } %>
</script>

{{-- Template attachments file uploader --}}
<script type="text/template" id="qq-attachments-survey-template">
	<div class="qq-uploader-selector qq-uploader qq-uploader-attachments" qq-drop-area-text="Arrastra un archivo hasta aquí">
		<div class="row">
			<div class="small-12 tablet-4 tablet-centered columns">
				<div id="button-upload" class="qq-upload-button-selector qq-upload-btn-file button tiny expand sky-blue btn-shadow radius">
					<div>Selecciona un archivo</div>
				</div>
			</div>
		</div>
		<div  id="bar-progress" class="qq-total-progress-bar-container-selector qq-total-progress-bar-container">
			<div role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" class="qq-total-progress-bar-selector qq-progress-bar qq-total-progress-bar"></div>
		</div>
		<div class="qq-upload-drop-area-selector qq-upload-drop-area" qq-hide-dropzone>
			<span class="qq-upload-drop-area-text-selector"></span>
		</div>
		<span class="qq-drop-processing-selector qq-drop-processing">
			<span>Processing dropped files...</span>
			<span class="qq-drop-processing-spinner-selector qq-drop-processing-spinner"></span>
		</span>
		<div class="content-list-attachments scroll-general-v">
			<ul class="qq-upload-list-selector qq-upload-list-attachments" aria-live="polite" aria-relevant="additions removals">
				<li>
					<div class="qq-progress-bar-container-selector">
						<div role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" class="qq-progress-bar-selector qq-progress-bar"></div>
					</div>
					<div class="row">
						<div class="small-12 columns">
							<span class="qq-upload-spinner-selector qq-upload-spinner-circle"></span>
							<img class="qq-thumbnail-selector" qq-max-size="45" qq-server-scale>
							<a class="preview-link" target="_blank">
								<span class="qq-upload-file-selector qq-upload-file"></span>
							</a>
							<span class="qq-upload-size-selector qq-upload-size"></span>

							<span class="qq-edit-filename-icon-selector qq-edit-filename-icon" aria-label="Edit filename"></span>
							<input class="qq-edit-filename-selector qq-edit-filename" tabindex="0" type="text">
							<button class="qq-btn qq-upload-cancel-selector qq-upload-cancel">Cancelar</button>
							<button class="qq-btn qq-upload-retry-selector qq-upload-retry">Procesar de nuevo</button>
							<button id="clean-upload" class="qq-btn qq-upload-delete-selector qq-upload-delete">Borrar</button>
							<span role="status" class="qq-upload-status-text-selector qq-upload-status-text"></span>
						</div>
					</div>
				</li>
			</ul>
		</div>
	</div>
</script>

{{-- Matriz question survey --}}
<script type="text-template" id="survey-matriz-question-tpl">
	<% if(!opcional_pregunta_encuesta && tipo_campo_pregunta != window._tp.typeQuestionField['agree_terms'] && !review) { %>
		<em class="required-msg thin-text gray-light-text text-xmd"><span class="alert-text">*</span> Pregunta obligatoria</em>
	<% } %>
	<div class="title-question-survey">
		<span class="pos-question-survey"><%- numero_pregunta_encuesta ? numero_pregunta_encuesta +'.' : '' %></span>
		<%= texto_pregunta_encuesta %>
	</div>
	<% if(texto_opcional_pregunta) { %>
		<p class="text-xmd gray-dark-text thin-text"><%- texto_opcional_pregunta %></p>
	<% } %>
	<table class="grid-matriz-survey responsive-table <%- review ? 'bordered' : ''%>">
		<thead>
			<tr>
				<th></th>
				<% _.each(campos_opciones, function (fieldOption) { %>
					<th data-field="head_<%- fieldOption.codigo_opcion_encuesta %>"><%- fieldOption.texto_opcion_encuesta %></th>
				<% }); %>
			</tr>
		</thead>

		<tbody>
			{{-- review answer --}}
			<% if(review) { %>
				<% if(!_.isNull(respuesta) && !_.isUndefined(respuesta)) { %>
					<% _.each(opciones, function (option) { %>
						<% var typeField = option.tipo_campo_opcion || tipo_campo_pregunta; %>
						<tr>
							<th id="matriz-option-<%- option.codigo_opcion_encuesta %>" class="<%- option.calculado_opcion_encuesta ? 'dark-text bold-text' : ''%>"><%- option.texto_opcion_encuesta %></th>
							<% _.each(campos_opciones, function (fieldOption) { %>
								<% if(typeField == window._tp.typeQuestionField['date'] || typeField == window._tp.typeQuestionField['before_date']) { %>

									<td><%- window.moment(respuesta[option.codigo_opcion_encuesta +'_'+ fieldOption.codigo_opcion_encuesta]).format('YYYY-MM-DD') %></td>

								<% } else if(typeField == window._tp.typeQuestionField['number_format']) { %>

									<td><%- Globalize.formatNumber(parseFloat(respuesta[option.codigo_opcion_encuesta +'_'+ fieldOption.codigo_opcion_encuesta])) %></td>

								<% } else if( typeField == window._tp.typeQuestionField['currency'] || typeField == window._tp.typeQuestionField['negative_currency']) { %>

									<td class="text-right"><%- Globalize.formatCurrency(parseFloat(respuesta[option.codigo_opcion_encuesta +'_'+ fieldOption.codigo_opcion_encuesta]), sigla_moneda || 'COP', {style: "symbol", minimumFractionDigits: 0, maximumFractionDigits: 2}) %></td>

								<% } else if( typeField == window._tp.typeQuestionField['percentage'] ) { %>

									<td class="text-right"><%- Globalize.formatNumber(parseFloat(respuesta[option.codigo_opcion_encuesta +'_'+ fieldOption.codigo_opcion_encuesta]), { style: "percent", round: 'round' }) %></td>

								<% } else { %>

									<td><%- respuesta[option.codigo_opcion_encuesta +'_'+ fieldOption.codigo_opcion_encuesta] %></td>

								<% } %>
							<% }); %>
						</tr>
					<% }); %>
				<% } %>
			<% }else { %>
				<% _.each(opciones, function (option) { %>
					<% var typeField = option.tipo_campo_opcion || tipo_campo_pregunta; %>
					<tr>
						<th id="matriz-option-<%- option.codigo_opcion_encuesta %>" class="<%- option.calculado_opcion_encuesta ? 'dark-text bold-text' : ''%>"><%- option.texto_opcion_encuesta %></th>
						<% _.each(campos_opciones, function (fieldOption) { %>
							<td headers="matriz-option-<%- option.codigo_opcion_encuesta %>">
							<% if( !typeField || !_.contains(['full_year','date','before_date','number_format','currency','negative_currency','single_check','multiple_check','percentage','integer'], _.findKey(window._tp.typeQuestionField, function(type){return type == typeField;})) ) { %>

								<div class="">
									<input type="text" name="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>_campo_<%- fieldOption.codigo_opcion_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>_campo_<%- fieldOption.referencia_opcion_encuesta || fieldOption.codigo_opcion_encuesta %>" value="<%- _.isObject(respuesta) ? respuesta[option.codigo_opcion_encuesta +'_'+ fieldOption.codigo_opcion_encuesta] : '' %>" placeholder="Escribe tu respuesta..." <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? '' : '' %><%- typeField == window._tp.typeQuestionField['singleText'] ? 'maxLength' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> <%- typeField == window._tp.typeQuestionField['singleText'] ? (longitud_pregunta_encuesta ? 'length='+longitud_pregunta_encuesta : 'length=200') : '' %> pattern="<%- _.findKey(window._tp.typeQuestionField, function (validate) { return validate == typeField; }) || '' %>" class="<%- option.calculado_opcion_encuesta ? 'calculate-field' : '' %>" <%- option.calculado_opcion_encuesta ? 'readonly=readonly' : '' %> <%- fieldOption.referencia_opcion_encuesta ? 'data-slug='+fieldOption.referencia_opcion_encuesta : '' %> >
								</div>

							<% } else if(typeField == window._tp.typeQuestionField['full_year']) { %>

								<div class="">
									<input type="text" name="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>_campo_<%- fieldOption.codigo_opcion_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>_campo_<%- fieldOption.codigo_opcion_encuesta %>" value="<%- _.isObject(respuesta) ? respuesta[option.codigo_opcion_encuesta +'_'+ fieldOption.codigo_opcion_encuesta] : '' %>" placeholder="YYYY" <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? '' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> pattern="full_year" class="full_year" maxlength="4" >
								</div>

							<% } else if(typeField == window._tp.typeQuestionField['date'] || typeField == window._tp.typeQuestionField['before_date']) { %>

								<div class="">
									<input type="text" name="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>_campo_<%- fieldOption.codigo_opcion_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>_campo_<%- fieldOption.codigo_opcion_encuesta %>" value="<%- _.isObject(respuesta) ? respuesta[option.codigo_opcion_encuesta +'_'+ fieldOption.codigo_opcion_encuesta] : '' %>" placeholder="Escribe tu respuesta..." <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? 'requiredOf' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> pattern="date" class="<%- typeField == window._tp.typeQuestionField['before_date'] ? 'datebeforepk' : 'datepk'%>" >
								</div>

							<% } else if(typeField == window._tp.typeQuestionField['number_format']) { %>

								<div class="">
									<input type="text" name="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>_campo_<%- fieldOption.codigo_opcion_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>_campo_<%- fieldOption.codigo_opcion_encuesta %>" value="<%- _.isObject(respuesta) && respuesta[option.codigo_opcion_encuesta +'_'+ fieldOption.codigo_opcion_encuesta] != null ? respuesta[option.codigo_opcion_encuesta +'_'+ fieldOption.codigo_opcion_encuesta] : 0 %>" placeholder="" <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? 'requiredOf' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> pattern="<%- _.findKey(window._tp.typeQuestionField, function (validate) { return validate == typeField; }) || '' %>" class="number-mask" <%- longitud_pregunta_encuesta ? 'length='+longitud_pregunta_encuesta : '' %> <%- longitud_pregunta_encuesta ? 'maxlength='+longitud_pregunta_encuesta : '' %> >
								</div>

							<% } else if( typeField == window._tp.typeQuestionField['currency'] || typeField == window._tp.typeQuestionField['negative_currency']) { %>
								<% var maskNegative = typeField == window._tp.typeQuestionField['negative_currency'] ? 'ncurrencyMasks' : 'currencyMasks'; %>

								<div class="">
									<input type="text" name="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>_campo_<%- fieldOption.codigo_opcion_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>_campo_<%- fieldOption.referencia_opcion_encuesta || fieldOption.codigo_opcion_encuesta %>" value="<%- _.isObject(respuesta) && respuesta[option.codigo_opcion_encuesta +'_'+ fieldOption.codigo_opcion_encuesta] != null ? respuesta[option.codigo_opcion_encuesta +'_'+ fieldOption.codigo_opcion_encuesta] : 0 %>" placeholder="" <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? 'requiredOf' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> class="<%- sigla_moneda ? window._tp[maskNegative][sigla_moneda.toLowerCase()] : window._tp[maskNegative]['cop'] %> <%- option.calculado_opcion_encuesta ? 'calculate-field' : '' %>" <%- option.calculado_opcion_encuesta ? 'readonly=readonly' : '' %> <%- fieldOption.referencia_opcion_encuesta ? 'data-slug='+fieldOption.referencia_opcion_encuesta : '' %> >
								</div>

							<% } else if( typeField == window._tp.typeQuestionField['single_check'] ) { %>

								<div class="">
									<input type="radio" name="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>_campo_<%- fieldOption.codigo_opcion_encuesta %>" value="<%- option.codigo_opcion_encuesta %>" <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? 'requiredOf' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> <%- respuesta == option.codigo_opcion_encuesta ? 'checked' : '' %> class="with-gap" >
									<label for="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>_campo_<%- fieldOption.codigo_opcion_encuesta %>"></label>
								</div>

							<% } else if( typeField == window._tp.typeQuestionField['multiple_check'] ) { %>

								<div class="">
									<input type="checkbox" name="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>_campo_<%- fieldOption.codigo_opcion_encuesta %>" value="<%- option.codigo_opcion_encuesta %>" data-abide-validator="<%- !opcional_pregunta_encuesta ? 'onChecked' : '' %><%- pregunta_padre ? ' requiredOf' : '' %>" data-relchecks="pregunta_<%- codigo_pregunta_encuesta %>_opcion" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> <%- _.isArray(respuesta) ? (_.contains(respuesta, option.codigo_opcion_encuesta) ? 'checked' : '') : (respuesta == option.codigo_opcion_encuesta ? 'checked' : '') %> class="filled-in" >
									<label for="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>_campo_<%- fieldOption.codigo_opcion_encuesta %>"></label>
								</div>

							<% } else if( typeField == window._tp.typeQuestionField['percentage'] ) { %>

								<div class="">
									<input type="text" name="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>_campo_<%- fieldOption.codigo_opcion_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>_campo_<%- fieldOption.referencia_opcion_encuesta || fieldOption.codigo_opcion_encuesta %>" value="<%- _.isObject(respuesta) && respuesta[option.codigo_opcion_encuesta +'_'+ fieldOption.codigo_opcion_encuesta] != null ? respuesta[option.codigo_opcion_encuesta +'_'+ fieldOption.codigo_opcion_encuesta] : 0 %>" placeholder="" <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? 'requiredOf' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> class="percentage-mask <%- option.calculado_opcion_encuesta ? 'calculate-field' : '' %>" <%- option.calculado_opcion_encuesta ? 'readonly=readonly' : '' %> <%- fieldOption.referencia_opcion_encuesta ? 'data-slug='+fieldOption.referencia_opcion_encuesta : '' %> >
								</div>

							<% } else if( typeField == window._tp.typeQuestionField['integer'] ) { %>

								<div class="">
									<input type="text" name="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>_campo_<%- fieldOption.codigo_opcion_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>_campo_<%- fieldOption.codigo_opcion_encuesta %>" value="<%- _.isObject(respuesta) && respuesta[option.codigo_opcion_encuesta +'_'+ fieldOption.codigo_opcion_encuesta] != null ? respuesta[option.codigo_opcion_encuesta +'_'+ fieldOption.codigo_opcion_encuesta] : 0 %>" placeholder="" <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? 'requiredOf' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> pattern="<%- _.findKey(window._tp.typeQuestionField, function (validate) { return validate == typeField; }) || '' %>" class="integer-mask" <%- longitud_pregunta_encuesta ? 'length='+longitud_pregunta_encuesta : '' %> <%- longitud_pregunta_encuesta ? 'maxlength='+longitud_pregunta_encuesta : '' %> >
								</div>
							<% } %>
							</td>
						<% }); %>
					</tr>
				<% }); %>
			<% } %>
		</tbody>
	</table>
</script>
