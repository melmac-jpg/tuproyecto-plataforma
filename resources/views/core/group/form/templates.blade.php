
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



