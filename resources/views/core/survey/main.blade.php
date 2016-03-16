@extends('core.survey.survey')

@section('survey.content')
	{{-- template survey form base --}}
	<script type="text/template" id="wrapper-main-survey-tpl">
		{!! Form::open(array('route' => null, 'data-abide' => '', 'id' => 'form-survey-base')) !!}
			<div class="row">
				<div class="small-12 columns">
					<div id="content-asked-questions" class="slick-form">
						{{-- render question item --}}
					</div>
				</div>
			</div>

			<div class="row">
				<div class="small-12 medium-5 medium-centered columns">
					{!! Form::submit('Guardar', array('class' => 'button medium expand sky-blue btn-shadow radius')) !!}
				</div>
			</div>
		{!! Form::close() !!}
	</script>

	{{--  --}}
	<script type="text/template" id="survey-open-question-tpl">
		<div class="item-question-survey wrapper-open-question">
			<div class="title-question-survey"><%= texto_pregunta_encuesta %></div>
			<input type="text" name="<%- codigo_pregunta_encuesta %>" value="" placeholder="Escribe tu respuesta..." <%- obligatoria_pregunta ? 'required' : '' %> >
		</div>
	</script>

	<script type="text/template" id="survey-single-answer-tpl">
		<div class="item-question-survey wrapper-single-answer">
			<div class="title-question-survey"><%= texto_pregunta_encuesta %></div>
			<ul class="list-checked-survey">
				<% _.each(opciones, function(option) { %>
					<li><input type="radio" name="<%%>" id="" value="<%- option.codigo_opcion_encuesta %>" placeholder=""><label for=""><%- option.texto_opcion_encuesta %></label></li>
				<% }) %>
			</ul>
		</div>
	</script>

	<script type="text/template" id="surver-multiple-answer-tpl">
		<div class="item-question-survey wrapper-single-answer">
			<div class="title-question-survey"><%= texto_pregunta_encuesta %></div>
			<ul class="list-checked-survey">
				<% _.each(opciones, function(option) { %>
					<li><input type="checkbox" name="<%- '' %>" id="" value="" placeholder=""><label for=""></label></li>
				<% }) %>
			</ul>
		</div>
	</script>
@stop
