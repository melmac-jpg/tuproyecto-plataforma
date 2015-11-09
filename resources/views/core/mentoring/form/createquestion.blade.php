<?php 

namespace App;
use Auth, Form, Lang;

?>

@if (Auth::check())
	{{ Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-create-mentoring') ) }}
		<fieldset>
				<small class="mentoring-terms">Queremos mejorar constantemente tu experiencia de aprendizaje y mentorías. Evaluarse mutuamente es parte esencial del proceso, te 	recomendamos ser objetivo en tus valoraciones y cordial con los demás.</small>
				<small class="mentoring-terms">Ambos reciben puntos y lo más importante, aprendemos todos.</small>
				<ul class="mentoring-terms-list">
					<li>
						<span class="fa-stack fa-lg check-error"><i class="fa fa fa-square fa-stack-2x"></i><i class="fa fa-times fa-stack-1x fa-inverse"></i></span>
						<span>Este no es el lugar para soporte (escribe a <a href="mailto:soporte@tuproyecto.co">soporte@tuproyecto.co</a>).</span>
					</li>
					<li>
						<span class="fa-stack fa-lg check-error"><i class="fa fa fa-square fa-stack-2x"></i><i class="fa fa-times fa-stack-1x fa-inverse"></i></span>
						<span>Aquí no se responden dudas sobre temas generales como convocatorias. Haz click {{ link_to_route('foro.index', 'AQUÍ') }} para ir al FORO.</span>
					</li>
				</ul>
			<a href="<%- Route.route('mentoria.index', {'rol':'emprendedor'}) %>" class="create-mentoring close content-close">&times;</a>
			<div class="row">
				<div class="large-12 columns">
					<label for="codigo_proyecto">Proyecto
					</label>
					{{ Form::select('codigo_proyecto', ['' => Lang::get('app.default.select')] + Proyecto::getProyectsUser(), '',
						array(
							'class' => 'chosen-select',
							'required' => 'required',
							'data-placeholder' => 'Elige un proyecto.'
						))
					}}
				</div>
			</div>
			<div class="row">
				<div class="large-4 columns">
					<label for="codigo_tipo_asesoria">Tema</label>
					{{ Form::select('codigo_tipo_asesoria', ['' => Lang::get('app.default.select')] + TemaMentoria::getThemes(), '',
						array(
							'class' => 'chosen-select',
							'required' => 'required',
							'data-placeholder' => 'Elige un tema.'
						))
					}}
				</div>
				<div class="large-8 columns">
					<label for="tags_mentoring">
						Selecciona los tags que esten relacionados con tu pregunta
					</label>
					{{ Form::text('tags_asesoria', null,
						array(
							'class' => '',
							'id' => 'tags_mentoring',
							'placeholder' => 'Agrega una etiqueta.'
						))
					}}
				</div>
			</div>
			<div class="row">
				<div class="large-12 columns">
					<label for="descripcion_asesoria">
						Descripción
					</label>
					<small class="mentoring-terms">Describe clara y concretamente en qué tema necesitas ayuda. Explica por qué consideras que es un tema importante para tu emprendimiento.  Cuéntanos lo que has hecho o investigado para resolverlo y cuáles son tus expectativas de un resultado exitoso para este proceso.</small>
					{{ Form::textarea('descripcion_asesoria', null,
						array(
							'class' => '',
							'rows' => '4',
							'placeholder' => 'Descripción',
							'required' => 'required'
						))
					}}
				</div>
			</div>
			<div class="row collapse">
				<div class="large-12 columns"><hr></div>
			</div>
			<div class="row">
				<div class="tablet-2 columns small-offset-8">
					<a href="<%- Route.route('mentoria.index', {'rol':'emprendedor'}) %>" class="button secondary white btn-shadow tiny expand">Cancelar</a>
				</div>
				<div class="tablet-2 columns text-right">
					{{ Form::submit('Solicitar Mentoria', array('class' => 'button tiny expand')) }}
				</div>
			</div>
		</fieldset>
	{{ Form::close() }}
@else
	@include('public.unauth', array('message' => Lang::get('forum.unauth.theme')))
@endif
