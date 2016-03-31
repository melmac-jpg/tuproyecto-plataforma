{{-- Stages --}}
{{--*/ $stages = App\EtapaProyecto::getStages(); /*--}}
{{--*/ $privacy = App\PrivacidadContenido::getPrivaciesContent(); /*--}}

{{-- New Templates for project --}}

<script type="text/template" id="edit-project-name-form-tpl">
	{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-edit-project-name') ) !!}
		<div class="row">
			<div class="columns small-12">
				<input type="text" name="nombre_usuario" value="<%- nombre_usuario %>" placeholder="Nombre" required>
			</div>
		</div>

		<input type="hidden" id="tags_usuario" name="tags_usuario" class="edit-field-text" value="" placeholder="Nombre">

		<div class="row">
			<div class="columns tablet-3 tablet-offset-9">
				{!! Form::submit('Guardar', array('class' => 'button tiny expand sky-blue btn-shadow radius')) !!}
			</div>
		</div>
	{!! Form::close() !!}
</script>

<script type="text/template" id="edit-project-location-form-tpl">
	{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-edit-project-location') ) !!}
		<div class="row">
			<div class="columns small-12">
				<select name="codigo_categoria_proyecto" class="chosen-select-deselect" required data-placeholder="Seleccione una categoria">
					<option value=""></option>
					@foreach( App\CategoriaProyecto::getCategoriesList() as $category)
						<option value="{{ $category->key }}" <%- codigo_categoria_proyecto == '{{ $category->key }}' ? 'selected': ''%> >{{ $category->value }}</option>
					@endforeach
				</select>
			</div>
		</div>
		<div class="row">
			<div class="columns small-12">
				<select name="codigo_ciudad" class="chosen-select-deselect" required data-placeholder="Seleccione una ubicación">
					<option value=""></option>
					@foreach( App\Ciudad::getCities() as $city)
						<option value="{{ $city->key }}" <%- codigo_ciudad == '{{ $city->key }}' ? 'selected': ''%> >{{ $city->value }}</option>
					@endforeach
				</select>
			</div>
		</div>

		<input type="hidden" id="tags_usuario" name="tags_usuario" class="edit-field-text" value="" placeholder="Nombre">

		<div class="row">
			<div class="columns tablet-3 tablet-offset-9">
				{!! Form::submit('Guardar', array('class' => 'button tiny expand sky-blue btn-shadow radius')) !!}
			</div>
		</div>
	{!! Form::close() !!}
</script>

<script type="text/template" id="edit-project-tags-form-tpl">
	{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-edit-project-tags') ) !!}
		<div class="row col-equal-height">
			<div class="small-6 columns">
				<input type="text" id="tags_usuario" name="tags_usuario" class="edit-field-text" value="" placeholder="Nombre">
			</div>
		</div>

		<div class="row col-equal-height">
			<div class="tablet-3 tablet-offset-6 columns">
				<button class="button tiny expand white btn-shadow radius close-editing">Cancelar</button>
			</div>
			<div class="tablet-3 columns">
				{!! Form::submit('Guardar', array('class' => 'button tiny expand sky-blue btn-shadow radius')) !!}
			</div>
		</div>
	{!! Form::close() !!}
</script>


<script type="text/template" id="edit-project-video-form-tpl">
	<div class="row">
		<div class="small-12 columns">
			{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-video-project') ) !!}
				<div class="row">
					<div class="small-12 columns">
						<div class="columns small-6">
							<div class="video-content-preview flex-video widescreen vimeo">
								<i class="icon icon-cam-video icon-placeholder"></i>
								<iframe id="video-project-preview" class="preview-video" src="<%- window.Misc.convertVideoEmbed(video_entidad,'embed') %>" scrolling="no" frameborder="0"></iframe>
							</div>
						</div>
						<div class="columns small-6">
							<small class="description-field-form text-left strip-bottom">Vídeo de Youtube</small>
							<input type="text" name="video_entidad" id="video-project-txt" placeholder="Introduce una URL de un vídeo en Youtube" value="<%- video_entidad %>">
						</div>
					</div>
				</div>
				<div class="row">
					<div class="columns tablet-3 tablet-offset-9">
						{!! Form::submit('Guardar', array('class' => 'button tiny expand sky-blue btn-shadow radius')) !!}
					</div>
				</div>
			{!! Form::close() !!}
		</div	
	</div>
</script>

<script type="text/template" id="edit-project-socials-form-tpl">
	{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-edit-project-socials') ) !!}

		<div class="row">
			<div class="small-2 columns">
				<span class="prefix prefix-icon">
					<i class="mdi mdi-twitter mdi-24"></i>
				</span>
			</div>
			<div class="small-10 columns">
				<input type="text" name="twitter_usuario" value="<%- twitter_usuario %>" placeholder="https://twitter.com" pattern="url">
			</div>
		</div>

		<div class="row">
			<div class="small-2 columns">
				<span class="prefix prefix-icon">
					<i class="mdi mdi-facebook mdi-24"></i>
				</span>
			</div>
			<div class="small-10 columns">
				<input type="text" name="facebook_usuario" value="<%- facebook_usuario %>" placeholder="https://www.facebook.com" pattern="url">
			</div>
		</div>

		<div class="row">
			<div class="small-2 columns">
				<span class="prefix prefix-icon">
					<i class="mdi mdi-linkedin mdi-24"></i>
				</span>
			</div>
			<div class="small-10 columns">
				<input type="text" name="linkedin_usuario" value="<%- linkedin_usuario %>" placeholder="https://linkedin.com" pattern="url">
			</div>
		</div>

		<div class="row">
			<div class="columns tablet-3 tablet-offset-9">
				{!! Form::submit('Guardar', array('class' => 'button tiny expand sky-blue btn-shadow radius')) !!}
			</div>
		</div>
	{!! Form::close() !!}
</script>

<script type="text/template" id="edit-project-interests-form-tpl">

	{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-edit-project-interests') ) !!}
		<div class="row">
			<div class="tablet-12 tablet-centered columns">
				{!! Form::select('codigo_sector_interes', ['' => ''] + App\SectorInteres::getInterests(), null, [
					'class'=> 'chosen-select',
					'data-placeholder' => 'Seleccione sector de interés',
					'required' => 'required'])
				!!}
			</div>
		</div>
		<div class="row">
			<div class="tablet-12 tablet-centered columns">
				<div class="row">
					<div class="tablet-3 tablet-offset-6 columns">
						<button class="button tiny expand white btn-shadow radius close-editing">Cancelar</button>
					</div>
					<div class="tablet-3 columns">
						{!! Form::submit('Agregar', array('class' => 'button tiny expand sky-blue btn-shadow radius')) !!}
					</div>
				</div>
			</div>
		</div>
	{!! Form::close() !!}

</script>

<script type="text/template" id="edit-project-members-form-tpl">

	{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-edit-project-members') ) !!}
		<div class="row">
			<div class="tablet-12 tablet-centered columns">
				<div class="row">
					<div class="row">
						<div class="small-12 columns">
							<span class="field-text">Invita una persona</span>
						</div>
					</div>
					</br>
					<div class="row">
						<div class="small-8 columns">
							<input type="text" id="email" name="email" placeholder="E-mail" required pattern="email">
						</div>
						<div class="columns small-4">
							<select name="codigo_rol_proyecto" class="chosen-select-deselect" required data-placeholder="Seleccione un rol">
								<option value=""></option>
								@foreach( App\RolProyecto::getProjectRol() as $roleproject)
									<option value="{{ $roleproject->key }}">{{ $roleproject->value }}</option>
								@endforeach
							</select>
						</div>
					</div>

					<div class="row">
						<div class="small-12 medium-6 columns">
							<input type="text" id="nombre_usuario" name="nombre_usuario" placeholder="Nombre" required maxlength="200" class="view-input">
						</div>
						<div class="small-12 medium-6 columns">
							<input type="text" id="primer_apellido_persona" name="primer_apellido_persona" placeholder="Apellido" required maxlength="200" class="view-input">
						</div>
						<input type="hidden" name="segundo_apellido_persona" placeholder="Apellido">
					</div>

					<div class="row">
						<div class="small-12 columns">
							<textarea name="mensaje_invitacion" placeholder="Mensaje" rows="2" data-abide-validator="maxLength" data-maxlen="200"></textarea>
						</div>
					</div>

					<div class="tablet-3 tablet-offset-6 columns">
						<button class="button tiny expand white btn-shadow radius close-editing">Cancelar</button>
					</div>
					<div class="tablet-3 columns">
						{!! Form::submit('Invitar', array('class' => 'button tiny expand sky-blue btn-shadow radius')) !!}
					</div>
				</div>
			</div>
		</div>
	{!! Form::close() !!}

</script>

<script type="text/template" id="edit-project-description-form-tpl">

	{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-edit-project-description') ) !!}
		<div class="row col-equal-height">
			<div class="small-11 columns">
				<textarea name="descripcion_entidad" rows="3" class="edit-field-text wysiwyg-single" required><%= descripcion_entidad %></textarea>
			</div>
			<div class="small-1 columns">
				{!! Form::submit('Guardar', array('class' => 'button tiny expand sky-blue btn-shadow radius')) !!}
			</div>
		</div>
	{!! Form::close() !!}

</script>

<script type="text/template" id="interest-item-project-tpl">
	<em><%- nombre_sector_interes %></em>
	<a href="#" title="Borrar" class="close remove-interest">&#215;</a>
</script>

<script type="text/template" id="member-item-project-tpl">
	<div class="row valign-middle">
		<div class="small-9 columns">
			<ul class="inline-list-grid pending-user-card align-top no-bullet">
				<li class="has-image">
					<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario}) ) %>" class="post-avatar" title="<%- nombre_usuario %>">
						<img src="<%- imagen_usuario ? imagen_usuario : window._tp.thumbs.avatar() %>" alt="<%= window.Misc.strToNickname(nickname_usuario) %>" class="rounded-img size45">
					</a>
				</li>
				<li>
					<ul class="no-bullet">
						<li>
							<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario }) ) %>" title="<%- nombre_usuario %>" class="name-user text-md">
								<%- nombre_usuario %>
							</a>
						</li>
						<li>
							<span class="light-text text-sm">
								<% if( !_.isUndefined(nombre_ciudad) &&  !_.isNull(nombre_ciudad)) { %>
									<span><%- nombre_ciudad %>, <%- nombre_pais %></span><span class="vertical-separator">&VerticalSeparator;</span>
								<% } %>
								<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario }) ) %>" class="dark-text"><%- window.Misc.strToNickname(nickname_usuario) %>
								</a>
							</span>
						</li>
						<li>
							<span class="text-xsm "><%- nombre_rol_proyecto %></span>
							<a href="#" title="Borrar" class="close remove-member">&#215;</a>
						</li>
					</ul>
				</li>

			</ul>
		</div>
	</div>
</script>

<script type="text/template" id="edit-project-sponsor-form-tpl">

	{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-edit-project-sponsors') ) !!}
		<div class="row">
			<div class="tablet-12 tablet-centered columns">
				{!! Form::select('codigo_patrocinador', ['' => ''] + App\Patrocinador::getSponsors(), null, [
					'class'=> 'chosen-select',
					'data-placeholder' => 'Seleccione un patrocinador',
					'required' => 'required'])
				!!}
			</div>
		</div>
		<div class="row">
			<div class="tablet-12 tablet-centered columns">
				<div class="row">
					<div class="tablet-3 tablet-offset-6 columns">
						<button class="button tiny expand white btn-shadow radius close-editing">Cancelar</button>
					</div>
					<div class="tablet-3 columns">
						{!! Form::submit('Agregar', array('class' => 'button tiny expand sky-blue btn-shadow radius')) !!}
					</div>
				</div>
			</div>
		</div>
	{!! Form::close() !!}

</script>

<script type="text/template" id="sponsor-item-project-tpl">

	<% if (!_.isUndefined(url_patrocinador) && !_.isNull(url_patrocinador) && url_patrocinador.length) { %>
		<a href="<%- url_patrocinador %>" title="<%- nombre_patrocinador %>" target="_blank">
			<img src="<%- imagen_patrocinador %>" alt="<%- nombre_patrocinador %>">
		</a>
		<% }else{ %>
		<img src="<%- imagen_patrocinador %>" alt="<%- nombre_patrocinador %>" title="<%- nombre_patrocinador %>">
	<% } %>	

	<a href="#" title="Borrar" class="close remove-sponsor">&#215;</a>
</script>

<script type="text/template" id="edit-project-summary-form-tpl">

	{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-edit-project-summary') ) !!}
		<div class="row col-equal-height">
			<div class="small-11 columns">
				<textarea name="resumen_proyecto" rows="3" placeholder="resumen" class="edit-field-text" required data-abide-validator="maxWords" data-maxlen="200"><%- resumen_proyecto %></textarea>
			</div>
			<div class="small-1 columns">
				{!! Form::submit('Guardar', array('class' => 'button tiny expand sky-blue btn-shadow radius')) !!}
			</div>
		</div>
	{!! Form::close() !!}

</script>

<script type="text/template" id="edit-project-documents-form-tpl">

	{!! Form::open(array('route' => 'adjunto.usuario.index', 'data-abide' => '', 'id' => 'form-edit-project-documents')) !!}
		<div class="row">
			<div class="small-12 medium-9 medium-centered columns">
				<p class="text-center">Archivos adjuntos</p>
				<% if(owner){ %>
					<small class="description-field-form text-center">En esta sección podrás cargar documentos adjuntos que sean requeridos para una convocatoria o para el proceso de aplicación a una red de inversión ángel.</small>
					<small class="description-field-form text-center">También puedes subir archivos que complementen la información de tu proyecto.
					</small>
				<% } %>	
			</div>
		</div>

		<div class="row">
			<div class="small-12 columns">
				<div id="fnuploader-attach-file" class="uploader-attachments"></div>
			</div>
		</div>
		<% if(owner){ %>
			<div class="row save-section">
				<div class="small-6 medium-6 medium-offset-3 columns">
					{!! Form::submit('Cargar archivos', array('class' => 'button tiny expand sky-blue btn-shadow radius')) !!}
				</div>
			</div>
		<% } %>	
	{!! Form::close() !!}

</script>

{{-- Template attachments file uploader --}}
<script type="text/template" id="qq-attachments-template">

	<div class="qq-uploader-selector qq-uploader qq-uploader-attachments" qq-drop-area-text="Documentos">
		<div class="row">
			<div class="small-12 tablet-3 tablet-centered columns">
				<div id="button-upload" class="qq-upload-button-selector qq-upload-btn-file button tiny expand sky-blue btn-shadow radius">
					<div>Selecciona tu archivo</div>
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
						<div class="tablet-4 columns">
							<div class="row">
								<div class="small-6 columns">
									{!! Form::select('codigo_documento', ( ['' => ''] + App\Documento::getDocuments() ), null, ['class' => 'chosen-select-nosearch qq-hide',
											'id' => 'codigo_documento',
											'data-placeholder' => 'Seleccione tipo',
											'required' => 'required'
										])
									!!}
									<span class="label-codigo-documento qq-hide">tipo de documento</span>
								</div>
								<div class="small-6 columns">
									{!! Form::select('codigo_privacidad_contenido', ( ['' => ''] + App\PrivacidadContenido::getPrivaciesContent() ), App\PrivacidadContenido::getPrivacy('private'), ['class' => 'chosen-select-nosearch',
											'id' => 'codigo_privacidad_contenido',
											'data-placeholder' => 'Seleccione privacidad',
											'required' => 'required'
										])
									!!}
									<span class="label-codigo_privacidad qq-hide">privacidad documento</span>
								</div>
							</div>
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


