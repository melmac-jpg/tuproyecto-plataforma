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


	<script type="text/template" id="question-documents-form-tpl">

		{!! Form::open(array('route' => 'adjunto.asesoria.index', 'data-abide' => '', 'id' => 'form-question-documents')) !!}
			<div class="row">
				<div class="small-12 columns">
					<div id="fnuploader-attach-file" class="uploader-attachments"></div>
				</div>
			</div>
				<div class="row save-section">
					<div class="small-6 medium-6 medium-offset-3 columns">
						{!! Form::submit('Cargar archivos', array('class' => 'button tiny expand sky-blue btn-shadow radius')) !!}
					</div>
				</div>
		{!! Form::close() !!}

	</script>

	{{-- Template attachments file uploader --}}
	<script type="text/template" id="qq-attachments-advice-template">

		<div class="qq-uploader-selector qq-uploader qq-uploader-attachments" qq-drop-area-text="Documentos">
			<div class="row">
				<div class="small-12 tablet-3 tablet-centered columns">
					<div id="button-upload" class="qq-upload-button-selector qq-upload-btn-file button tiny expand sky-blue btn-shadow radius">
						<div>Archivo</div>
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
							<div class="tablet-8 columns">
								<span class="qq-upload-spinner-selector qq-upload-spinner-circle"></span>
								<img class="qq-thumbnail-selector" qq-max-size="50" qq-server-scale>
								<a class="preview-link" target="_blank">
									<span class="qq-upload-file-selector qq-upload-file"></span>
								</a>
								<span class="qq-upload-size-selector qq-upload-size"></span>

								<span class="qq-edit-filename-icon-selector qq-edit-filename-icon" aria-label="Edit filename"></span>
								<input class="qq-edit-filename-selector qq-edit-filename" tabindex="0" type="text">
								<button class="qq-btn qq-upload-cancel-selector qq-upload-cancel">Cancelar</button>
								<button class="qq-btn qq-upload-retry-selector qq-upload-retry">procesar de nuevo</button>
								<button id="clean-upload" class="qq-btn qq-upload-delete-selector qq-upload-delete">Borrar</button>
								<span role="status" class="qq-upload-status-text-selector qq-upload-status-text"></span>
							</div>
						</div>
					</li>
				</ul>
			</div>
		</div>
	</script>

	<script type="text/template" id="documents-item-project-tpl">
		<ul class="attached-list-theme">
			<li>
				<span class="left link-attached-theme link-to-theme-video">
					<span class="thumb-icon"></span>
					<span><%= label_documento %></span>
				</span>
				<a href="#" title="Borrar" class="close remove-document">&#215;</a>
			</li>
		</ul>
	</script>