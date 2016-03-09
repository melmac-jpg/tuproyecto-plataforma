{{-- Stages --}}
{{--*/ $stages = App\EtapaProyecto::getStages(); /*--}}
{{--*/ $privacy = App\PrivacidadContenido::getPrivaciesContent(); /*--}}
<script type="text/template" id="stages-formproject-tpl">
	{!! Form::open(array('route' => null, 'data-abide' => '', 'id' => 'form-project-stages')) !!}
		<div class="row">
			<div class="small-4 medium-6 columns">
				<small class="text-info-form">Los campos marcados con &lowast; son obligatorios</small>
			</div>
			<div class="small-4 medium-4 columns text-right">
				<small class="text-info-form"Última actualización <span class="text-updated-at inst-color-invert"><%- updated_at || '' %></span></small>
			</div>
			<div class="small-4 medium-2 columns">
				{!! Form::submit('Guardar', array('class' => 'button tiny expand inst-bgcolor inst-color')) !!}
			</div>
		</div>

		<div class="row">
			<div class="small-12 columns">
				@if(isset($stages) && count($stages) > 0)
					<label class="text-center">¿En qué etapa de desarrollo se encuentra?</label>
					<ul class="small-block-grid-{{count($stages)}} list-stages-check text-center" data-equalizer="stages-equalizer">
						@foreach ($stages as $stage)
							<li>
								<input type="radio" name="codigo_etapa_proyecto" id="stage-<%= codigo_clase_emprendimiento %>-{{$stage->codigo_etapa_proyecto}}" value="{{$stage->codigo_etapa_proyecto}}" <%= codigo_etapa_proyecto == {{$stage->codigo_etapa_proyecto}} ? 'checked' : '' %>>
								<label for="stage-<%= codigo_clase_emprendimiento %>-{{$stage->codigo_etapa_proyecto}}" class="check-stage">
									<div class="item-phase-project" data-equalizer-watch="stages-equalizer">
										<div class="content-icon-phase">
											<i class="icon {{{$stage->icono_etapa_proyecto}}}"></i>
											<span class="title-phase">{{{ $stage->nombre_etapa_proyecto }}}</span>
										</div>
										<small class="description-phase">{{{ $stage->descripcionetapa_proyecto }}}</small>
									</div>
								</label>
							</li>
						@endforeach
					</ul>
				@endif
			</div>
		</div>

		<div class="row save-section">
			<div class="small-6 medium-7 columns">
				<small class="text-info-form">Los campos marcados con &lowast; son obligatorios.</small>
			</div>
			<div class="small-6 medium-2 medium-offset-3 columns">
				{!! Form::submit('Guardar', array('class' => 'button tiny expand inst-bgcolor inst-color')) !!}
			</div>
		</div>
	{!! Form::close() !!}
</script>

{{-- Bases --}}
<script type="text/template" id="bases-formproject-tpl">
	{!! Form::open(array('route' => null, 'data-abide' => '', 'id' => 'form-project-bases')) !!}
		<div class="row">
			<div class="small-4 medium-6 columns">
				<small class="text-info-form">Los campos marcados con &lowast; son obligatorios.</small>
			</div>
			<div class="small-4 medium-4 columns text-right">
				<small class="text-info-form">Última actualización <span class="text-updated-at inst-color-invert"><%- updated_at || '' %></span></small>
			</div>
			<div class="small-4 medium-2 columns">
				{!! Form::submit('Guardar', array('class' => 'button tiny expand inst-bgcolor inst-color')) !!}
			</div>
		</div>

		<div class="row">
			<div class="small-6 columns">
				<label for="nombre_proyecto">
					<span class="required-star">*</span>
					Nombre
					<% if( _.isString(nombre_proyecto) && nombre_proyecto.length > 0 ){ %>
						<i class="fa fa-check-square check-succes"></i>
					<% }else{ %>
						<span class="fa-stack fa-lg check-error"><i class="fa fa fa-square fa-stack-2x"></i><i class="fa fa-times fa-stack-1x fa-inverse"></i></span>
					<% } %>
				</label>
				<small class="description-field-form">Usa un nombre llamativo, fácil de recordar.</small>
				<input type="text" name="nombre_proyecto" value="<%- nombre_proyecto %>" placeholder="Nombre de tu proyecto" data-abide-validator="maxLength" data-maxlen="80" required>
			</div>
			<div class="small-6 columns">
				<label for="codigo_categoria_proyecto">
					<span class="required-star">*</span>
					Categoría
					<% if( codigo_categoria_proyecto > 0 ){ %>
						<i class="fa fa-check-square check-succes"></i>
					<% }else{ %>
						<span class="fa-stack fa-lg check-error"><i class="fa fa fa-square fa-stack-2x"></i><i class="fa fa-times fa-stack-1x fa-inverse"></i></span>
					<% } %>
				</label>
				<small class="description-field-form">Selecciona la categoría. Recuerda que más adelante podrás usar tags o palabras clave para clasificarlo.</small>
				<select name="codigo_categoria_proyecto" class="chosen-select-nosearch" required data-placeholder="Seleccione una categoria">
					<option value=""></option>
					@foreach( App\CategoriaProyecto::getCategories() as $key => $value)
						<option value="{{ $key }}" <%- codigo_categoria_proyecto == '{{ $key }}' ? 'selected': ''%> >{{ $value }}</option>
					@endforeach
				</select>
			</div>
		</div>

		<div class="row">
			<div class="small-12 medium-6 columns">
				<label for="resumen_proyecto">
					<span class="required-star">*</span>
					Resumen
					<% if( _.isString(resumen_proyecto) && resumen_proyecto.length > 0 ){ %>
						<i class="fa fa-check-square check-succes"></i>
					<% }else{ %>
						<span class="fa-stack fa-lg check-error"><i class="fa fa fa-square fa-stack-2x"></i><i class="fa fa-times fa-stack-1x fa-inverse"></i></span>
					<% }%>
				</label>
				<small class="description-field-form">Este es una breve descripción de los aspectos más importantes.</small>
				<textarea name="resumen_proyecto" rows="2" placeholder="Descripción" required data-abide-validator="maxWords" data-maxlen="200"><%- resumen_proyecto %></textarea>
			</div>
			<div class="small-12 medium-6 columns">
				<label for="codigo_ciudad">
					<span class="required-star">*</span>
					Ciudad
					<% if( codigo_ciudad > 0 ){ %>
						<i class="fa fa-check-square check-succes"></i>
					<% }else{ %>
						<span class="fa-stack fa-lg check-error"><i class="fa fa fa-square fa-stack-2x"></i><i class="fa fa-times fa-stack-1x fa-inverse"></i></span>
					<% } %>
				</label>
				<small class="description-field-form">Selecciona la ciudad.</small>
				<select name="codigo_ciudad" class="chosen-select" required data-placeholder="Seleccione una ciudad">
					<option value=""></option>
					@foreach( App\Ciudad::getCitiesList() as $key => $value)
						<option value="{{ $key }}" <%- codigo_ciudad == '{{ $key }}' ? 'selected': ''%> >{{ $value }}</option>
					@endforeach
				</select>

			</div>
		</div>
		<% if(codigo_clase_emprendimiento == window._tp.getClassEntrepreneurship['company'] ) {%>
			<div class="row">
				<div class="small-6 columns">
					<label for="nombre_proyecto">
						<span class="required-star">*</span>
						Nit
						<% if( _.isString(identificacion_proyecto) && identificacion_proyecto.length > 0  ){ %>
							<i class="fa fa-check-square check-succes"></i>
						<% }else{ %>
							<span class="fa-stack fa-lg check-error"><i class="fa fa fa-square fa-stack-2x"></i><i class="fa fa-times fa-stack-1x fa-inverse"></i></span>
						<% } %>
					</label>
					<small class="description-field-form">Nit Empresa.</small>
					<input type="text" name="identificacion_proyecto" value="<%- identificacion_proyecto %>" placeholder="Nit de tu empresa" required>
				</div>
			</div>
		<% } %>
		<div class="row save-section">
			<div class="small-6 medium-7 columns">
				<small class="text-info-form">Los campos marcados con &lowast; son obligatorios.</small>
			</div>
			<div class="small-6 medium-2 medium-offset-3 columns">
				{!! Form::submit('Guardar', array('class' => 'button tiny expand inst-bgcolor inst-color')) !!}
			</div>
		</div>
	{!! Form::close() !!}
</script>

{{-- Additional --}}
<script type="text/template" id="additional-formproject-tpl">
	{!! Form::open(array('route' => null, 'data-abide' => '', 'id' => 'form-project-additional')) !!}
		<div class="row">
			<div class="small-4 medium-6 columns">
				<small class="text-info-form">Los campos marcados con &lowast; son obligatorios.</small>
			</div>
			<div class="small-4 medium-4 columns text-right">
				<small class="text-info-form">Última actualización <span class="text-updated-at inst-color-invert"><%- updated_at || '' %></span></small>
			</div>
			<div class="small-4 medium-2 columns">
				{!! Form::submit('Guardar', array('class' => 'button tiny expand inst-bgcolor inst-color')) !!}
			</div>
		</div>

		<div class="row">
			<div class="small-12 medium-6 columns">
				<label for="url_edit_proyecto">
					Personaliza tu URL
					<% if( _.isString(url_proyecto) && url_proyecto.length > 0 ){ %>
						<i class="fa fa-check-square check-succes"></i>
					<% }else{ %>
						<span class="fa-stack fa-lg check-error"><i class="fa fa fa-square fa-stack-2x"></i><i class="fa fa-times fa-stack-1x fa-inverse"></i></span>
					<% } %>
				</label>
				<small class="description-field-form">
					La URL es la siguiente:
					<a href="<%= window.Misc.urlFull(Route.route( 'proyecto.proyecto', {'proyecto': url_proyecto})) %>" target="_blank" class="spacing-text">
						<%- window.Misc.urlFull('proyecto/') %><span class="inst-color-invert"><%- url_proyecto %></span>
					</a>
					Puedes editarla para crear una que consideres de más fácil lectura o más acorde.
				</small>
				<div class="row">
					<div class="small-7 columns">
						<label class="info-description inline"><%- window.Misc.urlFull('proyecto/') %></label>
					</div>
					<div class="small-5 columns">
						<input type="text" name="url_edit_proyecto" value="<%- url_proyecto %>" placeholder="Nueva URL" required pattern="alpha_num_dash">
					</div>
				</div>
			</div>
			<div class="small-12 medium-6 columns">
				<label for="privacidad_proyecto">
					<span class="required-star">*</span>
					Privacidad
					<% if( codigo_privacidad_contenido > 0 ){ %>
						<i class="fa fa-check-square check-succes"></i>
					<% }else{ %>
						<span class="fa-stack fa-lg check-error"><i class="fa fa fa-square fa-stack-2x"></i><i class="fa fa-times fa-stack-1x fa-inverse"></i></span>
					<% } %>
				</label>
				<small class="description-field-form">Puedes seleccionar la privacidad.</small>
				<select name="codigo_privacidad_contenido" class="chosen-select-nosearch" required data-placeholder="Seleccione la privacidad.">
					<option value=""></option>
					@foreach( $privacy as $key => $value)
						<option value="{{ $key }}" <%- codigo_privacidad_contenido == '{{ $key }}' ? 'selected' : ''%>>{{ $value }}</option>
					@endforeach
				</select>
			</div>
		</div>

		<div class="row">
			<div class="small-6 medium-6 columns">
				<label>
					Redes sociales
					<% if( (_.isString(facebook_proyecto) && facebook_proyecto.length > 0) && (_.isString(twitter_proyecto) && twitter_proyecto.length > 0) &&
						(_.isString(linkedin_proyecto) && linkedin_proyecto.length > 0) ){ %>
						<i class="fa fa-check-square check-succes"></i>
					<% }else{ %>
						<span class="fa-stack fa-lg check-error"><i class="fa fa fa-square fa-stack-2x"></i><i class="fa fa-times fa-stack-1x fa-inverse"></i></span>
					<% } %>
				</label>
				<small class="description-field-form">Si usas redes sociales puedes introducirlas aquí.</small>
				<div class="row">
					<div class="small-1 columns">
						<span class="prefix prefix-icon">
							<i class="icon icon-fb-f-neg"></i>
						</span>
					</div>
					<div class="small-11 columns">
						<input type="text" name="facebook_proyecto" pattern="url" value="<%- facebook_proyecto %>" placeholder="Introduce una URL de Facebook">
					</div>
				</div>
				<div class="row">
					<div class="small-1 columns">
						<span class="prefix prefix-icon">
							<i class="icon icon-tw-bird-neg"></i>
						</span>
					</div>
					<div class="small-11 columns">
						<input type="text" name="twitter_proyecto" pattern="url" value="<%- twitter_proyecto %>" placeholder="Introduce una URL de Twitter">
					</div>
				</div>
				<div class="row">
					<div class="small-1 columns">
						<span class="prefix prefix-icon">
							<i class="icon icon-li-logo-neg"></i>
						</span>
					</div>
					<div class="small-11 columns">
						<input type="text" name="linkedin_proyecto" pattern="url" value="<%- linkedin_proyecto %>" placeholder="Introduce una URL de Linkendin">
					</div>
				</div>
			</div>

			<div class="small-6 medium-6 columns">
				<label>
					Sitio web
					<% if( _.isString(pagina_web_proyecto) && pagina_web_proyecto.length > 0 ){ %>
						<i class="fa fa-check-square check-succes"></i>
					<% }else{ %>
						<span class="fa-stack fa-lg check-error"><i class="fa fa fa-square fa-stack-2x"></i><i class="fa fa-times fa-stack-1x fa-inverse"></i></span>
					<% } %>
				</label>
				<small class="description-field-form">Ingresa dirección web.
					<br>
					Ejemplo: http(s)://(www.)dominio.com.co
				</small>
				<div class="row">
					<div class="small-11 columns">
						<input type="text" name="pagina_web_proyecto" pattern="url" value="<%- pagina_web_proyecto %>" placeholder="Introduce una URL">
					</div>
				</div>
			</div>
		</div>

		<div class="row save-section">
			<div class="small-6 medium-7 columns">
				<small class="text-info-form">Los campos marcados con &lowast; son obligatorios.</small>
			</div>
			<div class="small-6 medium-2 medium-offset-3 columns">
				{!! Form::submit('Guardar', array('class' => 'button tiny expand inst-bgcolor inst-color')) !!}
			</div>
		</div>
	{!! Form::close() !!}
</script>

{{-- Financing --}}
<script type="text/template" id="financing-formproject-tpl">
	<div class="coming-soon-box">
		<span class="coming-soon-box">Próximamente</span>
	</div>
	{{--{!! Form::open(array('route' => null, 'data-abide' => '', 'id' => 'form-project-financing')) !!}
		<div class="row">
			<div class="small-4 medium-6 columns">
				<small class="text-info-form">Los campos marcados con &lowast; son obligatorios.</small>
			</div>
			<div class="small-4 medium-4 columns text-right">
				<small class="text-info-form">Última actualización <span class="text-updated-at inst-color-invert"><%- updated_at || '' %></span></small>
			</div>
			<div class="small-4 medium-2 columns">
				{{ Form::submit('Guardar', array('class' => 'button tiny expand inst-bgcolor inst-color')) }}
			</div>
		</div>

		<div class="row">
			<div class="small-12 columns">
				<ul class="small-block-grid-2">
					<li>
						<div class="block-form-field text-center">
							<input type="checkbox" class="checkfine" name="participa_convocatorias" id="participa_convocatorias" value="">
							<label for="participa_convocatorias">¿Quieres participar en convocatorias?
							</label>
							<small class="description-field-form">Si es aprobado te enviaremos información sobre las convoca - torias a las que puedes aplicar.</small>
						</div>
					</li>
					<li>
						<div class="block-form-field text-center">
							<input type="checkbox" class="checkfine" name="recibir_capital_inv" id="recibir_capital_inv" value="">
							<label for="recibir_capital_inv">¿Te interesa recibir capital de inversionistas?
							</label>
							<small class="description-field-form">Te pediremos una información adicional y si tu proyecto es probado, lo compartiremos con inversionistas interesados.</small>
						</div>
					</li>
				</ul>
			</div>
		</div>

		<div class="row save-section">
			<div class="small-6 medium-7 columns">
				<small class="text-info-form">Los campos marcados con &lowast; son obligatorios.</small>
			</div>
			<div class="small-6 medium-2 medium-offset-3 columns">
				{!! Form::submit('Guardar', array('class' => 'button tiny expand inst-bgcolor inst-color')) !!}
			</div>
		</div>
	{!! Form::close() !!}--}}
</script>

{{-- Business model --}}
<script type="text/template" id="businessmodel-formproject-tpl">
	{!! Form::open(array('route' => null, 'data-abide' => '', 'id' => 'form-project-businessmodel')) !!}
		<div class="row">
			<div class="small-4 medium-6 columns">
				<small class="text-info-form">Los campos marcados con &lowast; son obligatorios.</small>
			</div>
			<div class="small-4 medium-4 columns text-right">
				<small class="text-info-form">Última actualización <span class="text-updated-at inst-color-invert"><%- updated_at || '' %></span></small>
			</div>
			<div class="small-4 medium-2 columns">
				{!! Form::submit('Guardar', array('class' => 'button tiny expand inst-bgcolor inst-color')) !!}
			</div>
		</div>

		<div class="row">
			<div class="small-6 columns">
				<label for="codigo_modelo_negocio">
					<span class="required-star">*</span>
					Modelo de negocio
					<span class="fa-stack fa-lg check-error">
						<i class="fa fa fa-square fa-stack-2x"></i>
						<i class="fa fa-times fa-stack-1x fa-inverse"></i>
					</span>
				</label>
				<select name="codigo_modelo_negocio" id="chosen-business-model" class="chosen-select-nosearch" required data-placeholder="Seleccione un modelo de negocio">
					<option value=""></option>
					@foreach( App\ModeloNegocio::getBusinessModels() as $key => $value)
						<option value="{{ $key }}">{{ $value }}</option>
					@endforeach
				</select>
			</div>
		</div>

		<div class="row">
			<div class="small-12 columns">
				<small class="description-field-form">En cada aspecto encontrarás una descripción. Recuerda que puedes incluir imágenes y vídeos para hacer esta descripción más llamativa.</small>
				<div class="wrapper-tabs-form">
					<!-- Render business model tabs -->

				</div>
			</div>
		</div>

		<div class="row save-section">
			<div class="small-6 medium-7 columns">
				<small class="text-info-form">Los campos marcados con &lowast; son obligatorios.</small>
			</div>
			<div class="small-6 medium-2 medium-offset-3 columns">
				{!! Form::submit('Guardar', array('class' => 'button tiny expand inst-bgcolor inst-color')) !!}
			</div>
		</div>
	{!! Form::close() !!}
</script>

<script type="text/template" id="businessmodel-form-tpl">
	<% var flag = true, count = 1; %>
	<div class="small-3 columns">
		<ul class="tabs vertical tabs-form-tp" data-tab >

			<% _.each(items, function (item) { %>
				<li class="tab-title<%= flag ? ' active': ''%>">
					<a href="#box-panel-<%- item.codigo_pregunta_modelo_negocio %>">
						<i class="fa <%- _.isString(item.texto_respuesta_modelo_negocio) && item.texto_respuesta_modelo_negocio.length ? 'fa-check-square check-succes' : 'fa-square check-uncheck' %>"></i>
						<%- count++ %>. <%- item.pregunta_modelo_negocio %>
					</a>
				</li>
				<% flag = false; %>
			<% })%>

		</ul>
	</div>

	<div class="small-9 columns">
		<div class="tabs-content tabs-content-form">

			<% flag = true, count = 1; %>
			<% _.each(items, function(item) { %>
				<div class="content<%= flag ? ' active': ''%>" id="box-panel-<%- item.codigo_pregunta_modelo_negocio %>">
					<div class="row">
						<div class="small-12 columns">
							<label for="respuesta_<%- item.codigo_pregunta_modelo_negocio %>"><%- item.pregunta_modelo_negocio %></label>
							<small class="description-field-form"><%= item.descripcion_pregunta_modelo_negocio %></small>

							<textarea name="respuesta_<%- item.codigo_pregunta_modelo_negocio %>" rows="4" data-abide-validator="maxWords" data-maxlen="200"><%- item.texto_respuesta_modelo_negocio %></textarea>
						</div>
					</div>
				</div>
				<% flag = false; %>
			<% }); %>

		</div>
	</div>
</script>

{{-- Audiovisual --}}
<script type="text/template" id="audiovisual-formproject-tpl">
	{!! Form::open(array('route' => 'file.temp' , 'id' => "form-audiovisual-project", 'data-abide' => '')) !!}
		<div class="row">
			<div class="small-4 medium-6 columns">
				<small class="text-info-form">Los campos marcados con &lowast; son obligatorios.</small>
			</div>
			<div class="small-4 medium-4 columns text-right">
				<small class="text-info-form">Última actualización <span class="text-updated-at inst-color-invert"><%- updated_at || '' %></span></small>
			</div>
			<div class="small-4 medium-2 columns">
				{!! Form::submit('Guardar', array('class' => 'button tiny expand inst-bgcolor inst-color')) !!}
			</div>
		</div>

		<div class="row">
			<div class="small-12 columns text-center">
				<label for="imagen_proyecto">
					Imagen
					<% if( _.isString(imagen_proyecto) && imagen_proyecto.length ){ %>
						<i class="fa fa-check-square check-succes"></i>
					<% }else{ %>
						<span class="fa-stack fa-lg check-error"><i class="fa fa fa-square fa-stack-2x"></i><i class="fa fa-times fa-stack-1x fa-inverse"></i></span>
					<% } %>
				</label>
				<input type="hidden" name="imagen_proyecto" id="imagen_proyecto" value="<%- imagen_proyecto %>">

				<div class="row">
					<div class="small-12 medium-6 columns">
						<div id="project-picture-image" class="image-thumbnail-preview">
							<img id="project-image" src="<%- imagen_proyecto %>" alt="<%- nombre_proyecto %>" title="<%- nombre_proyecto %>">
							<i class="icon icon-cam icon-placeholder"></i>
						</div>
					</div>
					<div class="small-12 medium-6 columns">
						<div id="fine-uploader-image" class="uploader-image"></div>
					</div>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="small-12 columns">
				<hr/>
			</div>
		</div>

		<div class="row">
			<div class="small-12 columns text-center">
				<label for="">
					Vídeo
					<% if( _.isString(video_proyecto) && video_proyecto.length ){ %>
						<i class="fa fa-check-square check-succes"></i>
					<% }else{ %>
						<span class="fa-stack fa-lg check-error"><i class="fa fa fa-square fa-stack-2x"></i><i class="fa fa-times fa-stack-1x fa-inverse"></i></span>
					<% } %>
				</label>

				<div class="row">
					<div class="small-12 medium-6 columns">
						<div class="video-content-preview flex-video widescreen vimeo">
							<i class="icon icon-cam-video icon-placeholder"></i>
							<iframe id="video-project-preview" class="preview-video" src="<%- window.Misc.convertVideoEmbed(video_proyecto,'embed') %>" scrolling="no" frameborder="0"></iframe>
						</div>
					</div>
					<div class="small-12 medium-6 columns">
						<small class="description-field-form text-left strip-bottom">Vídeo de Youtube</small>
						<input type="text" name="video_proyecto" id="video-project-txt" placeholder="Introduce una URL de un vídeo en Youtube" value="<%- video_proyecto %>">
					</div>
				</div>
			</div>
		</div>

		<div class="row save-section">
			<div class="small-6 medium-7 columns">
				<small class="text-info-form">Los campos marcados con &lowast; son obligatorios.</small>
			</div>
			<div class="small-6 medium-2 medium-offset-3 columns">
				{!! Form::submit('Guardar', array('class' => 'button tiny expand inst-bgcolor inst-color')) !!}
			</div>
		</div>
	{!! Form::close() !!}
</script>

<script type="text/template" id="qq-template-image">
	<div class="qq-uploader-selector qq-uploader-project-img">

		<!-- Section drop image -->
	    <div class="qq-upload-drop-area-selector" qq-hide-dropzone>
	        <span class="qq-upload-drop-area-text-selector"></span>
	    </div>
	    <small class="description-field-form text-left strip-bottom">Imagen (tamaño recomendado, ancho 770px largo 460px).</small>
		<!-- Buttons -->
	    <div class="row">
	    	<div class="small-12 medium-6 columns buttons">
		        <div class="qq-upload-button-selector button tiny expand inst-bgcolor inst-color">
		            <div>Selecciona tu imagen</div>
		        </div>
	    	</div>
	    </div>
	    <!-- Progress bar -->
	    <div class="qq-total-progress-bar-container-selector qq-total-progress-bar-container">
	        <div role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" class="qq-total-progress-bar-selector qq-progress-bar qq-total-progress-bar"></div>
	    </div>
	    <ul class="qq-upload-list-selector" aria-live="polite" aria-relevant="additions removals">
	    	<li></li>
	    </ul>

	    <dialog class="qq-alert-dialog-selector">
	        <div class="qq-dialog-message-selector"></div>
	        <div class="qq-dialog-buttons">
	            <button class="qq-cancel-button-selector">Cerrar</button>
	        </div>
	    </dialog>

	    <dialog class="qq-confirm-dialog-selector">
	        <div class="qq-dialog-message-selector"></div>
	        <div class="qq-dialog-buttons">
	            <button class="qq-cancel-button-selector">No</button>
	            <button class="qq-ok-button-selector">Si</button>
	        </div>
	    </dialog>

	    <dialog class="qq-prompt-dialog-selector">
	        <div class="qq-dialog-message-selector"></div>
	        <input type="text">
	        <div class="qq-dialog-buttons">
	            <button class="qq-cancel-button-selector">Cancelar</button>
	            <button class="qq-ok-button-selector">Continuar</button>
	        </div>
	    </dialog>
	</div>
</script>

{{-- Team Project --}}
<script type="text/template" id="team-formproject-tpl">
	<div class="row">
		<div class="small-12 columns text-left">
			<label class="inst-color-invert">Invita personas</label>
			<small class="text-info-form">Adiciona los usuarios para que conformen el equipo.</small>
		</div>
	</div>

	<hr />

	<div class="row">
		<div class="small-12 medium-3 columns">
			<a href="#" class="left text-center button tiny extend inst-bgcolor inst-color add-user-to-team">
				<i class="fa fa-user-plus"></i>
				Invitar
			</a>
		</div>
	</div>

	<div class="row">
		<div class="small-12 columns">
			<div class="content-data-list content-team-project-list">
				<ul id="users-team-project" class="list-chip-info">
					<!-- Render team list -->
				</ul>
			</div>
		</div>
	</div>
</script>

{{-- Item user team list --}}
<script type="text/template" id="team-project-item-list-tpl">
	<div class="item-chip-info">
		<div class="img-chip-info">
			<img src="<%- imagen_usuario %>" alt="" title="" >
		</div>
		<div class="content-chip-info">
			<span><%- nombre_usuario %></span>
		</div>
		<a href="#" title="Quitar" class="close close-chip-info" >x</a>
	</div>
</script>

<script type="text/template" id="invite-user-to-project-tpl">
	{!! Form::open(array('route' => null, 'data-abide' => '', 'id' => 'form-project-team-user')) !!}
		<div class="row">
			<div class="small-12 columns">
				<label>
					Invita una persona
				</label>
			</div>
		</div>

		<div class="row">
			<div class="small-12 columns">
				<input type="text" name="correo_electronico" placeholder="E-mail" required pattern="email">
			</div>
		</div>

		<div class="row">
			<div class="small-12 medium-6 columns">
				<input type="text" name="nombre_usuario" placeholder="Nombre" required maxlength="200">
			</div>
			<div class="small-12 medium-6 columns">
				<input type="text" name="apellido_usuario" placeholder="Apellido" required maxlength="200">
			</div>
		</div>

		<div class="row">
			<div class="small-12 columns">
				<textarea name="mensaje_invitacion" placeholder="Mensaje" rows="2" data-abide-validator="maxLength" data-maxlen="200"></textarea>
			</div>
		</div>

		<div class="row">
			<div class="small-12 columns">
				<input type="submit" value="Invitar" class="button small expand inst-bgcolor inst-color">
			</div>
		</div>
	{!! Form::close() !!}
</script>

{{-- Products --}}
<script type="text/template" id="products-formproject-tpl">
	<div id="content-product-project">
		<div class="row">
			<div class="medium-9 columns">
				<label class="inst-color-invert">Productos</label>
			</div>
		</div>
		<div class="row">
			<div class="small-12 columns">
				<div class="wrap-pagination">
					<!-- Render Pagination-->
				</div>
			</div>
			<div class="small-12 columns">
				<div class="content-data-list content-product-project-list">
					@include('public.noresults')
					<ul id="products-project-list" class="list-chip-info browse-list-project">
						<!-- Render product list -->
					</ul>
					<div class="small-12 columns">
						<div class="wrap-pagination">
							<!-- Render Pagination-->
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</script>
{{-- Item product list --}}
<script type="text/template" id="product-project-item-list-tpl">
	<div class="item-chip-info">
		<div class="row collapse valign-middle">
			<div class="small-2 columns">
				<div class="img-chip-info">
					<a href="<%= window.Misc.urlFull( Route.route('marketplace.show', {'marketplace': url_producto})) %>" title="<%- nombre_producto %>" class="item-thumb">
						<img src="<%= imagen_producto %>" alt="<%= nombre_producto %>"/>
					</a>
				</div>
			</div>

			<div class="small-9 columns">
				<div class="content-chip-info">
					<ul class="info-item-list no-bullet">
						<li>
							<h4 class="title-detail-product-main lighter-text sky-blue">
								<span class="field-text"><%- nombre_producto %></span>
							</h4>
						</li>	
						<li><p class="dark-text"><%- window.Misc.maxLen(resumen_producto, 200, '') %></p></li>
						<li><span class="dark-text"><%- nombre_categoria_producto %></span></li>
					</ul>
				</div>
			</div>
		</div>
		<!--<a href="#" title="Quitar" class="close close-chip-info on-remove-product" >x</a>-->
	</div>
</script>
{{-- Projections --}}
<script type="text/template" id="projections-formproject-tpl">
	<div class="coming-soon-box">
		<span class="coming-soon-box">Próximamente</span>
	</div>
</script>
{{-- Attachments --}}
<script type="text/template" id="attachments-formproject-tpl">
	{!! Form::open(array('route' => 'adjunto.proyecto.index', 'data-abide' => '', 'id' => 'form-project-attachments')) !!}
		<div class="row">
			<div class="small-4 medium-6 columns">
				<small class="text-info-form">Los campos marcados con &lowast; son obligatorios</small>
			</div>
			<div class="small-4 medium-4 columns text-right">
				<small class="text-info-form">Última actualización <span class="text-updated-at inst-color-invert"><%- updated_at || '' %></span></small>
			</div>
			<div class="small-4 medium-2 columns">
				{!! Form::submit('Cargar archivos', array('class' => 'button tiny expand inst-bgcolor inst-color')) !!}
			</div>
		</div>

		<div class="row">
			<div class="small-12 medium-9 medium-centered columns">
				<label class="text-center">
					Archivos adjuntos
					<% if( _.isString(nombre_proyecto) && nombre_proyecto.length > 0 ){ %>
						<i class="fa fa-check-square check-succes"></i>
					<% }else{ %>
						<span class="fa-stack fa-lg check-error"><i class="fa fa fa-square fa-stack-2x"></i><i class="fa fa-times fa-stack-1x fa-inverse"></i></span>
					<% } %>
				</label>
				<small class="description-field-form text-center">En esta sección podrás cargar documentos adjuntos que sean requeridos para una convocatoria o para el proceso de aplicación a una red de inversión ángel.</small>
				<small class="description-field-form text-center">También puedes subir archivos que complementen la información de tu proyecto.</small>
			</div>
		</div>

		<div class="row">
			<div class="small-12 columns">
				<div id="fnuploader-attach-file" class="uploader-attachments"></div>
			</div>
		</div>

		<div class="row save-section">
			<div class="small-6 medium-7 columns">
				<small class="text-info-form">Los campos marcados con &lowast; son obligatorios.</small>
			</div>
			<div class="small-6 medium-2 medium-offset-3 columns">
				{!! Form::submit('Cargar archivos', array('class' => 'button tiny expand inst-bgcolor inst-color')) !!}
			</div>
		</div>
	{!! Form::close() !!}
</script>




{{-- New Templates for project --}}

<script type="text/template" id="edit-project-name-form-tpl">
	{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-edit-project-name') ) !!}
		<div class="row">
			<div class="columns small-12">
				<input type="text" name="nombre_proyecto" value="<%- nombre_proyecto %>" placeholder="Nombre" required>
			</div>
		</div>

		<input type="hidden" id="tags_proyecto" name="tags_proyecto" class="edit-field-text" value="" placeholder="Nombre">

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

		<input type="hidden" id="tags_proyecto" name="tags_proyecto" class="edit-field-text" value="" placeholder="Nombre">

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
				<input type="text" id="tags_proyecto" name="tags_proyecto" class="edit-field-text" value="" placeholder="Nombre">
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
								<iframe id="video-project-preview" class="preview-video" src="<%- window.Misc.convertVideoEmbed(video_proyecto,'embed') %>" scrolling="no" frameborder="0"></iframe>
							</div>
						</div>
						<div class="columns small-6">
							<small class="description-field-form text-left strip-bottom">Vídeo de Youtube</small>
							<input type="text" name="video_proyecto" id="video-project-txt" placeholder="Introduce una URL de un vídeo en Youtube" value="<%- video_proyecto %>">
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
				<input type="text" name="twitter_proyecto" value="<%- twitter_proyecto %>" placeholder="https://twitter.com" pattern="url">
			</div>
		</div>

		<div class="row">
			<div class="small-2 columns">
				<span class="prefix prefix-icon">
					<i class="mdi mdi-facebook mdi-24"></i>
				</span>
			</div>
			<div class="small-10 columns">
				<input type="text" name="facebook_proyecto" value="<%- facebook_proyecto %>" placeholder="https://www.facebook.com" pattern="url">
			</div>
		</div>

		<div class="row">
			<div class="small-2 columns">
				<span class="prefix prefix-icon">
					<i class="mdi mdi-linkedin mdi-24"></i>
				</span>
			</div>
			<div class="small-10 columns">
				<input type="text" name="linkedin_proyecto" value="<%- linkedin_proyecto %>" placeholder="https://linkedin.com" pattern="url">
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
							<input type="text" id="primer_apellido_usuario" name="primer_apellido_usuario" placeholder="Apellido" required maxlength="200" class="view-input">
						</div>
						<input type="hidden" name="segundo_apellido_usuario" placeholder="Apellido">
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
				<textarea name="descripcion_proyecto" rows="3" class="edit-field-text wysiwyg-single" required><%= descripcion_proyecto %></textarea>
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
								<%- [nombre_usuario, primer_apellido_usuario, segundo_apellido_usuario].join(' ') %>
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

	{!! Form::open(array('route' => 'adjunto.proyecto.index', 'data-abide' => '', 'id' => 'form-edit-project-documents')) !!}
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

		{{-- <dialog class="qq-alert-dialog-selector">
			<div class="qq-dialog-message-selector"></div>
			<div class="qq-dialog-buttons">
				<button class="qq-cancel-button-selector button tiny secondary close-reveal-modal">Cerrar</button>
			</div>
		</dialog>

		<dialog class="qq-confirm-dialog-selector">
			<div class="qq-dialog-message-selector"></div>
			<div class="qq-dialog-buttons">
				<button class="qq-cancel-button-selector">No</button>
				<button class="qq-ok-button-selector">Si</button>
			</div>
		</dialog>

		<dialog class="qq-prompt-dialog-selector">
			<div class="qq-dialog-message-selector"></div>
			<input type="text">
			<div class="qq-dialog-buttons">
				<button class="qq-cancel-button-selector">Cancelar</button>
				<button class="qq-ok-button-selector">Continuar</button>
			</div>
		</dialog> --}}

		{{-- <div class="backdrop"></div> --}}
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


