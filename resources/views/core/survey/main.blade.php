@extends('core.survey.survey')

@section('survey.content')
	{{-- template survey form base --}}
	<script type="text/template" id="wrapper-main-survey-tpl">
		<div class="row">
			<div class="small-12 columns">
				<div id="content-form-survey" class="panel-content">
					{!! Form::open(array('route' => null, 'data-abide' => '', 'id' => 'form-survey-base')) !!}
						<div class="row">
							<div class="small-12 columns">
								<div id="content-asked-questions" class="slick-survey">
									{{-- render question item --}}
								</div>
							</div>
						</div>

						<div class="row">
							<div class="small-12 tablet-4 tablet-centered columns">
								{!! Form::submit('Guardar', array('class' => 'button medium expand sky-blue btn-shadow radius')) !!}
							</div>
						</div>
					{!! Form::close() !!}
				</div>
			</div>
		</div>
	</script>

	{{-- open question survey --}}
	<script type="text/template" id="survey-open-question-tpl">
		<div class="item-question-survey wrapper-open-question <%- clase_pregunta_encuesta == window._tp.classQuestionSurvey['hidden'] ? 'hidesoft' : '' %>">
			<div class="title-question-survey"><%= texto_pregunta_encuesta %></div>
			<input type="text" name="<%- codigo_pregunta_encuesta %>" value="" placeholder="Escribe tu respuesta..." <%- !opcional_pregunta_encuesta ? 'required' : '' %> >
		</div>
	</script>
	{{-- single answer survey --}}
	<script type="text/template" id="survey-single-answer-tpl">
		<div class="item-question-survey wrapper-single-answer <%- clase_pregunta_encuesta == window._tp.classQuestionSurvey['hidden'] ? 'hidesoft' : '' %>">
			<div class="title-question-survey"><%= texto_pregunta_encuesta %></div>
			<ul class="list-checked-survey">
				<% _.each(opciones, function(option) { %>
					<li><input type="radio" name="pregunta_<%- codigo_pregunta_encuesta %>_opcion" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>" value="<%- option.codigo_opcion_encuesta %>" <%- !opcional_pregunta_encuesta ? 'required' : '' %>><label for="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>"><%- option.texto_opcion_encuesta %></label></li>
				<% }) %>
			</ul>
		</div>
	</script>
	{{-- multiple answer survey --}}
	<script type="text/template" id="surver-multiple-answer-tpl">
		<div class="item-question-survey wrapper-multiple-answer <%- clase_pregunta_encuesta == window._tp.classQuestionSurvey['hidden'] ? 'hidesoft' : '' %>">
			<div class="title-question-survey"><%= texto_pregunta_encuesta %></div>
			<ul class="list-checked-survey">
				<% _.each(opciones, function(option) { %>
					<li><input type="checkbox" name="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>" id="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>" value="<%- option.codigo_opcion_encuesta %>" <%- !opcional_pregunta_encuesta ? 'required' : '' %>><label for="pregunta_<%- codigo_pregunta_encuesta %>_opcion_<%- option.codigo_opcion_encuesta %>"><%- option.texto_opcion_encuesta %></label></li>
				<% }) %>
			</ul>
		</div>
	</script>
@stop
