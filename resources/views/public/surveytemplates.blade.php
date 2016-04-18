{{-- template survey form base --}}
<script type="text/template" id="wrapper-main-survey-tpl">
	<div class="row">
		<div class="small-12 columns">
			<div id="content-form-survey">
				{!! Form::open(array('route' => null, 'data-abide' => '', 'id' => 'form-survey-base')) !!}
					<div class="row">
						<div class="small-12 columns">
							<div class="panel-content with-title content-detail-survey">
								<h4 class="title-panel white-text bold-header" style="<%- color_encuesta ? 'color:'+ color_encuesta +';' : '' %><%- color_fondo_encuesta ? 'background-color:'+ color_fondo_encuesta +';' : '' %>">
									<i class="mdi mdi-pencil-box-outline mdi-36 vcenter icon-title"></i>
									<%- nombre_encuesta %>
								</h4>
								<% if(descripcion_encuesta) { %>
									<p class="gray-dark-text description-survey"><%- descripcion_encuesta %></p>
								<% } %>
							</div>
							<div id="content-asked-questions" class="content-panels">
								{{-- render question item --}}
							</div>
							<div class="buttons-action-survey hidesoft">
								<div class="row">
									<div class="small-12 tablet-2 tablet-offset-8 columns text-right">
										<button type="button" class="page-prev-survey button expand xmedium white-skyblue btn-shadow radius">Anterior</button>
									</div>
									<div class="small-12 tablet-2 columns text-right">
										{{-- <button type="button" class="page-next-survey button expand xmedium sky-blue btn-shadow radius">Siguiente</button> --}}
										<input class="page-next-survey button expand xmedium sky-blue btn-shadow radius" area-text="<%- label_finalizar ? label_finalizar : 'Finalizar' %>" type="submit" value="Siguiente">
									</div>
								</div>
							</div>
						</div>
					</div>
				{!! Form::close() !!}
			</div>
		</div>
	</div>
</script>

{{-- wrapper questions survey --}}
<script type="text/template" id="survey-wrapper-questions-tpl">
	<div id="grouping-survey-<%- codigo_grupo_pregunta_encuesta %>" class="grouping-survey-questions panel-item">
		<div class="title-panel">
			<h4 class="dark-text heavy-header"><%- nombre_grupo_pregunta_encuesta %></h4>
			<p class="gray-dark-text text-md"><%- desc_grupo_pregunta_encuesta %></p>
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

{{-- open question survey --}}
<script type="text/template" id="survey-open-question-tpl">
	<div class="title-question-survey">
		<span class="pos-question-survey"><%- numero_pregunta_encuesta ? numero_pregunta_encuesta +'.' : '' %></span>
		<%= texto_pregunta_encuesta %>
	</div>
	<div class="row">
		<div class="small-12 columns">
			<% if( !tipo_campo_pregunta || !_.contains(['longText','cities','pass_confirm','agree_terms'], _.findKey(window._tp.typeQuestionField, function(type){return type == tipo_campo_pregunta;})) ) { %>

				<div class="row">
					<div class="tablet-6 medium-5 columns end">
						<input type="text" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="<%- respuesta %>" placeholder="Escribe tu respuesta..." <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? 'requiredOf' : '' %><%- tipo_campo_pregunta == window._tp.typeQuestionField['singleText'] ? 'maxLength' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> <%- tipo_campo_pregunta == window._tp.typeQuestionField['singleText'] ? 'data-maxlen=200' : '' %> pattern="<%- _.findKey(window._tp.typeQuestionField, function (validate) { return validate == tipo_campo_pregunta; }) || '' %>" class="<%- tipo_campo_pregunta == window._tp.typeQuestionField['number'] ? 'spinner-quantity' : '' %>" >
					</div>
				</div>

			<% }else if(tipo_campo_pregunta == window._tp.typeQuestionField['longText']) { %>

				<textarea name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" placeholder="Escribe tu respuesta..." <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="maxWords<%- pregunta_padre ? ' requiredOf' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> data-maxlen="200"><%- respuesta %></textarea>

			<% }else if(tipo_campo_pregunta == window._tp.typeQuestionField['cities']) { %>

				<div class="row">
					<div class="tablet-6 medium-5 columns end">
						<select name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" class="chosen-select" <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-placeholder="Seleccione una ubicación" placeholder="Seleccione una ubicación">
							<option value=""></option>
							@foreach( App\Ciudad::getCities() as $city)
								<option value="{{ $city->key }}" <%- respuesta == '{{ $city->key }}' ? 'selected': ''%> >{{ $city->value }}</option>
							@endforeach
						</select>
					</div>
				</div>

			<% }else if(tipo_campo_pregunta == window._tp.typeQuestionField['pass_confirm']) { %>

				<div class="row">
					<div class="small-12 tablet-5 medium-4 columns">
						<input type="password" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="" placeholder="clave" <%- !opcional_pregunta_encuesta ? 'required' : '' %> pattern="alpha_num_dash" >
						<small class="error">La clave solo acepta caracteres alfanuméricos sin asentos, ni caracteres extraños.</small>
					</div>
					<div class="small-12 tablet-5 medium-4 columns end">
						<input type="password" value="" placeholder="confirma la clave" data-equalto="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" <%- !opcional_pregunta_encuesta ? 'required' : '' %> pattern="alpha_num_dash" >
						<small class="error">Las claves no coinciden</small>
					</div>
				</div>

			<% }else if(tipo_campo_pregunta == window._tp.typeQuestionField['agree_terms']) { %>

				<div class="row">
					<div class="small-12 columns">
						<div id="terms-content" class="terms-content text-center">
							<input type="checkbox" name="pregunta_<%- codigo_pregunta_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_0" value="yes" <%- !opcional_pregunta_encuesta ? 'required' : '' %> >
							<label for="" class="label-terms dark-text">
								Acepto los {!! link_to_route('terminos', 'Términos de Uso', [], ['target' => '_blank', 'class' => 'sky-blue-text bold-text']) !!} y
								{!! link_to_route('privacidad', 'Políticas de Privacidad', [], ['target' => '_blank', 'class' => 'sky-blue-text bold-text']) !!} de
								<span class="bold-text dark-text">{{{ ucwords( App\RegistroSesion::getInstitutionName() ) }}}.</span>
							</label>
							<small class="error">Para poder utilizar nuestros servicios, debes aceptar las condiciones del servicio de {{{ ucwords( App\RegistroSesion::getInstitutionName() ) }}}.</small>
						</div>
					</div>
				</div>
			<% } %>
		</div>
	</div>
</script>
{{-- single answer survey --}}
<script type="text/template" id="survey-single-answer-tpl">
	<div class="title-question-survey">
		<span class="pos-question-survey"><%- numero_pregunta_encuesta ? numero_pregunta_encuesta +'.' : '' %></span>
		<%= texto_pregunta_encuesta %>
	</div>
	<div class="row">
		<div class="small-12 columns">
			<ul class="list-checked-survey no-bullet">
				<% _.each(opciones, function(option) { %>
					<li>
						<input type="radio" name="pregunta_<%- codigo_pregunta_encuesta %>_opcion" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>" value="<%- option.codigo_opcion_encuesta %>" <%- !opcional_pregunta_encuesta ? 'required' : '' %> data-abide-validator="<%- pregunta_padre ? 'requiredOf' : '' %>" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> <%- respuesta == option.codigo_opcion_encuesta ? 'checked' : '' %> class="filter-radio option-check-survey" >
						<label for="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>"><%- option.texto_opcion_encuesta %></label>
					</li>
				<% }) %>
			</ul>
		</div>
	</div>
</script>
{{-- multiple answer survey --}}
<script type="text/template" id="surver-multiple-answer-tpl">
	<div class="title-question-survey">
		<span class="pos-question-survey"><%- numero_pregunta_encuesta ? numero_pregunta_encuesta +'.' : '' %></span>
		<%= texto_pregunta_encuesta %>
	</div>
	<div class="row">
		<div class="small-12 columns">
			<ul class="list-checked-survey no-bullet">
				<% _.each(opciones, function(option) { %>
					<li>
						<input type="checkbox" name="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>" value="<%- option.codigo_opcion_encuesta %>" data-abide-validator="<%- !opcional_pregunta_encuesta ? 'onChecked' : '' %><%- pregunta_padre ? ' requiredOf' : '' %>" data-relchecks="pregunta_<%- codigo_pregunta_encuesta %>_opcion" <%- pregunta_padre ? 'data-requiredof=pregunta_'+ pregunta_padre + '_opcion_'+ (codigo_opcion_encuesta ? codigo_opcion_encuesta : '0') : '' %> <%- subpregunta_pregunta ? 'area-has-subquestion' : '' %> <%- _.isArray(respuesta) ? (_.contains(respuesta, option.codigo_opcion_encuesta) ? 'checked' : '') : (respuesta == option.codigo_opcion_encuesta ? 'checked' : '') %> class="filter-check option-check-survey" >
						<label for="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>"><%- option.texto_opcion_encuesta %></label>
					</li>
				<% }) %>
			</ul>
		</div>
	</div>
</script>
