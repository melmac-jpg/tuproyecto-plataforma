	{{-- Templates for mentor --}}
	<script type="text/template" id="edit-mentor-assistance-form-tpl">

		{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-edit-mentor-assistance') ) !!}
			<div class="row col-equal-height valign-bottom">
				<div class="mobile-9 tablet-10 columns">
					<textarea name="forma_ayuda_mentoria" id="forma_ayuda_mentoria" rows="3" placeholder="Ingresa un resumen" class="edit-field-text" required data-abide-validator="maxWords" data-maxlen="200"><%- forma_ayuda_mentoria %></textarea>
				</div>
				<div class="mobile-3 tablet-2 columns">
					{!! Form::submit('Guardar', array('class' => 'button tiny expand sky-blue btn-shadow radius')) !!}
				</div>
			</div>
		{!! Form::close() !!}

	</script>

	{{-- Info mentoring asisstance template --}}
	<script type="text/template" id="info-assistance-mentor-tpl">
		<div class="content-assistance-mentoring field-for-edit edit-field clearfix" data-edit-template="assistance">
			<p class="text-assistance-mentoring block-text-medium clean-bottom mentoring-top-info-item"><%- forma_ayuda_mentoria %><%= !forma_ayuda_mentoria.length ? '<span class="edit-no-result text-dmd">Ingresa un resumen</span>' : '' %>
			</p>
			<button class="edit-field-button"><i class="mdi mdi-pencil"></i></button>
		</div>
		<div class="field-editing">
			{{-- Render template edit form--}}
		</div>
	</script>

	{{-- Info user experience template --}}
	<script type="text/template" id="edit-mentor-experience-form-tpl">

		{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-edit-mentor-experience') ) !!}
			<div class="row col-equal-height valign-bottom">
				<div class="mobile-9 tablet-10 columns">
					<textarea name="experiencia_usuario" id="experiencia_usuario" rows="3" placeholder="Ingresa un resumen" class="edit-field-text" required data-abide-validator="maxWords" data-maxlen="200"><%- experiencia_usuario %></textarea>
				</div>
				<div class="mobile-3 tablet-2 columns">
					{!! Form::submit('Guardar', array('class' => 'button tiny expand sky-blue btn-shadow radius')) !!}
				</div>
			</div>
		{!! Form::close() !!}

	</script>

	<script type="text/template" id="info-experience-mentor-tpl">
		<div class="content-experience-mentor field-for-edit edit-field clearfix" data-edit-template="experience">
			<p class="text-experience-mentor block-text-medium clean-bottom mentor-top-info-item"><%- experiencia_usuario %><%= !experiencia_usuario.length ? '<span class="edit-no-result text-dmd">Ingresa un resumen</span>' : '' %>
			</p>
			<button class="edit-field-button"><i class="mdi mdi-pencil"></i></button>
		</div>
		<div class="field-editing">
			{{-- Render template edit form--}}
		</div>
	</script>

	<script type="text/template" id="edit-mentor-expertise-form-tpl">
		{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-edit-mentor-expertise') ) !!}
			<div class="row">
				<div class="small-12 columns input-field">
					<div id="mentor-specialities-container">
						<select name="codigo_especialidad_destaca" id="codigo_especialidad_destaca" class="browser-default choice-select choice-filter-specialities" required placeholder="Seleccione una especialidad">
							<option></option>
							@foreach( App\Especialidad::getSpecialties() as $key => $value)
								<option value="{{ $key }}" <%- codigo_especialidad == '{{ $key }}' ? 'selected': ''%> >{{ $value }}
								</option>
							@endforeach
						</select>
						<label>Especialidad:</label>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="columns tablet-4 tablet-offset-8">
					{!! Form::submit('Guardar', array('class' => 'button tiny expand sky-blue btn-shadow radius')) !!}
				</div>
			</div>
		{!! Form::close() !!}
	</script>

	{{-- Info mentor expertise template --}}
	<script type="text/template" id="info-expertise-mentor-tpl">
		<div class="edit-field" data-dropdown="drop-edit-form-alt" aria-controls="drop-edit-form-alt" data-options="align:right" aria-expanded="false" data-edit-template="expertise">
			<span class="edit-field project-top-info-item text-lg">
				<span id="project-category-edit" class="gray-light-text field-text"><em><%- nombre_especialidad %></em><%= _.isUndefined(nombre_especialidad) ||  _.isNull(nombre_especialidad) ? '<span class="edit-no-result project-top-info-item text-dmd">Especialidad...</span>' : '' %>
				</span>
			</span>
			<button class="edit-field-button vtop"><i class="mdi mdi-pencil"></i></button>
		</div>
	</script>