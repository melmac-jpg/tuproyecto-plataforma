<script type="text/template" id="edit-user-name-form-tpl">

	{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-edit-user-name') ) !!}

		<div class="row">
			<div class="columns small-12">
				<input type="text" name="nombre_usuario" value="<%- nombre_usuario %>" placeholder="Nombre" required>
			</div>
		</div>

		<div class="row">
			<div class="columns small-6">
				<input type="text" name="primer_apellido_persona" value="<%- primer_apellido_persona %>" placeholder="Primer apellido" required>
			</div>
			<div class="columns small-6">
				<input type="text" name="segundo_apellido_persona" value="<%- segundo_apellido_persona %>" placeholder="Segundo apellido">
			</div>
		</div>

		{{-- <div class="row">
			<div class="columns small-12">
				<input type="text" name="nickname_usuario" value="<%- nickname_usuario %>" placeholder="Nickname" required>
			</div>
		</div> --}}

		<div class="row">
			<div class="columns tablet-3 tablet-offset-9">
				{!! Form::submit('Guardar', array('class' => 'button tiny expand sky-blue btn-shadow radius')) !!}
			</div>
		</div>
	{!! Form::close() !!}
</script>

<script type="text/template" id="edit-user-location-form-tpl">

	{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-edit-user-location') ) !!}


		<div class="row">
			<div class="columns small-12">
				<input type="text" name="nickname_usuario" value="<%- nickname_usuario %>" placeholder="Nickname" required>
			</div>
		</div>

		<div class="row">
			<div class="columns small-12">
				<input type="text" name="profesion_usuario" value="<%- profesion_usuario %>" placeholder="Titulo profesional" required>
			</div>
		</div>

		<div class="row">
			<div class="columns small-6">
				<select name="codigo_ciudad" class="chosen-single chosen-single-with-deselect" required data-placeholder="Seleccione una ubicación">
					<option value=""></option>
					@foreach( App\Ciudad::getCities() as $city)
						<option value="{{ $city->key }}" <%- codigo_ciudad == '{{ $city->key }}' ? 'selected': ''%> >{{ $city->value }}</option>
					@endforeach
				</select>
			</div>
		</div>

		<div class="row">
			<div class="columns tablet-3 tablet-offset-9">
				{!! Form::submit('Guardar', array('class' => 'button tiny expand sky-blue btn-shadow radius')) !!}
			</div>
		</div>
	{!! Form::close() !!}

</script>

<script type="text/template" id="edit-user-biography-form-tpl">

	{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-edit-user-biography') ) !!}
		<div class="row col-equal-height valign-bottom">
			<div class="small-9 tablet-10 columns">
				<textarea name="biografia_usuario" rows="3" class="edit-field-text" required data-abide-validator="maxLength" data-maxlen="235" ><%- biografia_usuario %></textarea>
			</div>
			<div class="small-3 tablet-2 columns">
				{!! Form::submit('Guardar', array('class' => 'button tiny expand sky-blue btn-shadow radius')) !!}
			</div>
		</div>
	{!! Form::close() !!}

</script>

<script type="text/template" id="edit-user-basic-data-form-tpl">

	{!! Form::open( ['action' => null, 'data-abide' => '', 'id' => 'form-edit-user-basic-data'] ) !!}
		<div class="row">
			<div class="columns small-6">
				<input type="text" name="pagina_web_usuario" value="<%- pagina_web_usuario %>" placeholder="Página web" pattern="url">
			</div>
			<div class="columns small-6">
				<div class="row">
					<div class="small-4 columns">
						<select name="year" class="chosen-select" required data-placeholder="{{ Lang::choice('app.year', 1) }}">
							<option value=""></option>
							@foreach( TuProyecto::getPastYears() as $key => $value)
								<option value="{{ $key }}" <%- window.moment(fecha_nacimiento_usuario).format('YYYY') == '{{ $key }}' ? 'selected': ''%> >{{ $value }}</option>
							@endforeach
						</select>
					</div>
					<div class="small-5 columns">
						<select name="month" class="chosen-select-nosearch" required data-placeholder="{{ Lang::choice('app.month', 1) }}">
							<option value=""></option>
							@foreach( TuProyecto::getMonths() as $key => $value)
								<option value="{{ $key }}" <%- window.moment(fecha_nacimiento_usuario).format('M')  == '{{ $key }}' ? 'selected': ''%> >{{ $value }}</option>
							@endforeach
						</select>
					</div>
					<div class="small-3 columns">
						<select name="day" class="chosen-select-nosearch" required data-placeholder="{{ Lang::choice('app.day', 1) }}">
							<option value=""></option>
							@for($i = 1; $i <= 31; $i++)
								<option value="{{ $i  }}" <%- window.moment(fecha_nacimiento_usuario).format('D') == '{{ $i }}' ? 'selected': ''%> >{{ $i }}</option>
							@endfor
						</select>
					</div>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="columns small-6">
				<em><%- correo_electronico %></em>
			</div>
			<div class="columns small-4">
				<input type="text" name="direccion_usuario" value="<%- direccion_usuario %>" placeholder="Dirección domicilio">
			</div>
			<div class="columns small-2">
				<input type="text" name="barrio_usuario" value="<%- barrio_usuario %>" placeholder="Barrio">
			</div>
		</div>

		<div class="row">
			<div class="columns small-6">
				<input type="text" name="movil_usuario" value="<%- movil_usuario %>" placeholder="Celular">
			</div>
			<div class="columns small-6">
				<input type="text" name="telefono_usuario" value="<%- telefono_usuario %>" placeholder="Teléfono Fijo">
			</div>
		</div>

		<div class="row">
			<div class="columns small-6">
				<select name="genero_persona" class="chosen-select-nosearch" required data-placeholder="Seleccione genero">
					<option value=""></option>
					@foreach( App\Usuario::$gender as $key => $value)
						<option value="{{ $key }}" <%- genero_persona == '{{ $key }}' ? 'selected': ''%> >{{ $value }}</option>
					@endforeach
				</select>
			</div>
			<div class="columns small-6">
				<select name="estado_civil_persona" class="chosen-select-nosearch" required data-placeholder="Seleccione estado civil">
					<option value=""></option>
					@foreach( App\Usuario::$maritalStatus as $key => $value)
						<option value="{{ $key }}" <%- estado_civil_persona == '{{ $key }}' ? 'selected': ''%> >{{ $value }}</option>
					@endforeach
				</select>
			</div>
		</div>

		<div class="row">
			<div class="columns small-6">
				<input type="text" name="identificacion_usuario" value="<%- identificacion_usuario %>" placeholder="Número de identificación">
			</div>
		</div>

		<div class="row">
			<div class="columns tablet-3 tablet-offset-9">
				{!! Form::submit('Guardar', array('class' => 'button tiny expand sky-blue btn-shadow radius')) !!}
			</div>
		</div>
	{!! Form::close() !!}

</script>

<script type="text/template" id="edit-user-socials-form-tpl">
	{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-edit-user-socials') ) !!}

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

<script type="text/template" id="edit-user-rol-form-tpl">

	{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-edit-user-rol') ) !!}

		<ul class="check-role-entrepreneurship small-block-grid-3">
			@foreach(App\RolInstitucion::getRoles() as $rol)
				<li>
					<input name="rol_{{ $rol->id }}" id="rol_{{ $rol->id }}" type="checkbox" value="{{ $rol->id }}" class="role-check rol-type-{{ $rol->id }}" data-abide-validator="onChecked" data-relchecks="role-check" <%- $.inArray({{ $rol->id }}, JSON.parse(rol_usuario_institucion)) != -1 ? 'checked="checked"' : '' %>>
					<label for="rol_{{ $rol->id }}">
						<span class="circle-role circle-reflex-bottom small icon-30">
							<i class="{{ $rol->icono_rol ?: 'mdi mdi-checkbox-blank-circle' }}"></i>
						</span>
						<span class="rol-name text-md">{{ $rol->title }}</span>
						<i class="icon-rol-check mdi mdi-24"></i>
					</label>
				</li>
			@endforeach
		</ul>

		<div class="row">
			<div class="columns tablet-4 tablet-offset-8">
				{!! Form::submit('Guardar', array('class' => 'button tiny expand sky-blue btn-shadow radius')) !!}
			</div>
		</div>
	{!! Form::close() !!}
</script>

<script type="text/template" id="edit-user-experience-form-tpl">

	{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-edit-user-experience') ) !!}
		<div class="row col-equal-height valign-bottom">
			<div class="small-9 tablet-10 columns">
				<textarea name="experiencia_usuario" rows="3" class="edit-field-text" required><%- experiencia_usuario %></textarea>
			</div>
			<div class="small-3 tablet-2 columns">
				{!! Form::submit('Guardar', array('class' => 'button tiny expand sky-blue btn-shadow radius')) !!}
			</div>
		</div>
	{!! Form::close() !!}

</script>

<script type="text/template" id="edit-user-reasons-form-tpl">

	{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-edit-user-reasons') ) !!}
		<div class="row">
			<div class="tablet-8 tablet-centered columns">
				{!! Form::select('codigo_razon_registro', ['' => ''] + App\RazonRegistro::getReasons(), null, [
					'class'=> 'chosen-select',
					'data-placeholder' => 'Seleccione un razón',
					'required' => 'required'])
				!!}
			</div>
		</div>
		<div class="row">
			<div class="tablet-8 tablet-centered columns">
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

<script type="text/template" id="edit-user-education-form-tpl">

	{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-edit-user-education') ) !!}
		<div class="row">
			<div class="tablet-4 columns">
				{!! Form::select('codigo_nivel_educacion', ['' => ''] + App\NivelEducacion::getLevels(), null, [
					'class'=> 'chosen-select',
					'data-placeholder' => 'Seleccione nivel educación',
					'required' => 'required'])
				!!}
			</div>
			<div class="tablet-8  columns">
				{!! Form::text('nombre_nivel_educacion', null, [
					'placeholder' => 'Disciplina académica',
					'required' => 'required']
				) !!}
			</div>
		</div>
		<div class="row">
			<div class="tablet-12 columns">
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

<script type="text/template" id="edit-user-specialities-form-tpl">

	{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-edit-user-specialities') ) !!}
		<div class="row">
			<div class="tablet-12 tablet-centered columns">
				{!! Form::select('codigo_especialidad', ['' => ''] + App\Especialidad::getSpecialties(), null, [
					'class'=> 'chosen-select',
					'data-placeholder' => 'Seleccione una especialidad',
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

<script type="text/template" id="edit-user-interests-form-tpl">

	{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-edit-user-interests') ) !!}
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

{{-- Image Profile template --}}
<script type="text/template" id="main-image-profile-user-tpl">
	<img src="<%- imagen_usuario %>" alt="<%- nickname_usuario %>" title="<%- nickname_usuario %>" class="image-user-profile" onerror="if (this.src != '{{ config('tuproyecto.no_image') }}') this.src = '{{ config('tuproyecto.no_image') }}';">
	<% if(owner){ %>
		<button id="change-image-step-profile" class="edit-photo change-photo small">
			<div class="edit-photo-content">
				<i class="mdi mdi-camera mdi-24 vcenter"></i>
				<span>Añadir una Imagen</span>
				<span class="editing-photo-message">Cambiar Imagen</span>
			</div>
		</button>
	<% } %>
	<input type="hidden" id="imagen_usuario" name="imagen_usuario" value="<%- imagen_usuario %>">
</script>

<script type="text/template" id="reason-item-user-tpl">
	<em><%- nombre_razon_registro %></em>
	<a href="#" title="Borrar" class="close remove-reason">&#215;</a>
</script>

<script type="text/template" id="education-item-user-tpl">
	<em><%- nombre_nivel_educacion %></em>
	<em><%- disciplina %></em>

	<a href="#" title="Borrar" class="close remove-education">&#215;</a>
</script>

<script type="text/template" id="speciality-item-user-tpl">
	<em><%- nombre_especialidad %></em>
	<a href="#" title="Borrar" class="close remove-speciality">&#215;</a>
</script>

<script type="text/template" id="interest-item-user-tpl">
	<em><%- nombre_sector_interes %></em>
	<a href="#" title="Borrar" class="close remove-interest">&#215;</a>
</script>

{{-- Info Basic Profile template --}}
<script type="text/template" id="info-basic-profile-tpl">
	<h3 class="title-detail-product-main lighter-text dark-text clean-top edit-field" data-dropdown="drop-edit-form" aria-controls="drop-edit-form" data-options="align:right" aria-expanded="false" data-edit-template="name">
		<span class="field-text"><%- nombre_usuario %></span>
		<button class="edit-field-button"><i class="mdi mdi-pencil"></i></button>
	</h3>
</script>

{{-- Info Location Profile template --}}
<script type="text/template" id="info-location-profile-tpl">
	<div class="edit-field" data-dropdown="drop-edit-form" aria-controls="drop-edit-form" data-options="align:right" aria-expanded="false" data-edit-template="location">
		<span class="edit-field project-top-info-item text-lg">
		<span><%- profesion_usuario %></span>
		<span class="slah-separator">&frasl;</span>
			<span id="project-category-edit" class="gray-light-text field-text"><em><%- nickname_usuario %></em><%= !nickname_usuario.length ? '<span class="edit-no-result project-top-info-item text-dmd">Categoria...</span>' : '' %></span>
			<span class="slah-separator">&frasl;</span>
			<span class="gray-light-text field-text">
				<% if(!_.isUndefined(nombre_ciudad) && !_.isNull(nombre_ciudad)) { %>
					<i class="mdi mdi-map-marker-radius mdi-21 vcenter"></i>
					<%- nombre_ciudad %>, <%- nombre_pais %>
				<% }else { %>
					<span class="edit-no-result text-dmd">Ciudad, País</span>
				<% } %>
			</span>
		</span>
		<button class="edit-field-button vtop"><i class="mdi mdi-pencil"></i></button>
	</div>
</script>

{{-- Info summary Profile template --}}
<script type="text/template" id="info-summary-profile-tpl">
	<div id="user-biography-container" class="editable-item">
		<div class="content-description-profile field-for-edit edit-field clearfix" data-edit-template="biography">
			<p class="block-text-xmedium"><%- window.Misc.maxLen(biografia_usuario, 235) %></p>
			<button class="edit-field-button"><i class="mdi mdi-pencil"></i></button>
		</div>
		<div class="field-editing">
			{{-- Render template edit form--}}
		</div>
	</div>
</script>

<script type="text/template" id="info-basic-user-profile-tpl">
	<div class="panel-info with-title <%- owner ? 'editable' : '' %>">
		<div id="user-basic-container" class="editable-item clearfix">
			<h5 class="title-panel text-left">
				<span class="field-text">Actualización Datosd</span>
				<button class="edit-field-button edit-field right" data-dropdown="drop-edit-form-alt" aria-controls="drop-edit-form-alt" aria-expanded="false" data-options="align:left;" data-edit-template="basic"><i class="mdi mdi-pencil"></i></button>
			</h5>
		</div>
		<ul class="data-basic-profile tablet-block-grid-2">
			<li>
				<div class="item-basic-profile">
					<span class="icon-data-basic"><i class="mdi mdi-web"></i></span>
					<em>
						<% if (!_.isUndefined(pagina_web_usuario) && !_.isNull(pagina_web_usuario) && window.Misc.isUrl(pagina_web_usuario)) { %>
							<a href="<%- pagina_web_usuario %>" target="_blank"><%- pagina_web_usuario %></a>
						<% } %>
					</em>
				</div>
			</li>
			<li>
				<div class="item-basic-profile">
					<span class="icon-data-basic"><i class="mdi mdi-cake"></i></span>
					<em><%- window.moment(fecha_nacimiento_usuario, "YYYY MM DD").format("Do MMMM") %></em>
				</div>
			</li>

			</li>
			<% if(owner) { %>
				<li>
					<div class="item-basic-profile">
						<span class="icon-data-basic"><i class="mdi mdi-email"></i></span>
						<em><%- correo_electronico %></em>
						<span class="right light-text"><i class="mdi mdi-lock"></i></span>
					</div>
				</li>
				<li>
					<div class="item-basic-profile">
						<span class="icon-data-basic"><i class="mdi mdi-home"></i></span>
						<em><%- direccion_usuario %> <%- barrio_usuario %></em>
						<span class="right light-text"><i class="mdi mdi-lock"></i></span>
					</div>
				</li>
				<li>
					<div class="item-basic-profile">
						<span class="icon-data-basic"><i class="mdi mdi-cellphone-android"></i></span>
						<em><%- movil_usuario %></em>
						<span class="right light-text"><i class="mdi mdi-lock"></i></span>
					</div>
				</li>
				<li>
					<div class="item-basic-profile">
						<span class="icon-data-basic"><i class="mdi mdi-phone"></i></span>
						<em><%- telefono_usuario %></em>
						<span class="right light-text"><i class="mdi mdi-lock"></i></span>
					</div>
				</li>
				<li>
					<div class="item-basic-profile">
						<span class="icon-data-basic"><i class="mdi mdi-gender-male-female"></i></span>
						<em><%- nombre_genero %></em>
						<span class="right light-text"><i class="mdi mdi-lock"></i></span>
					</div>
				</li>
				<li>
					<div class="item-basic-profile">
						<span class="icon-data-basic"><i class="mdi mdi-human-male-female"></i></span>
						<em><%- nombre_estado_civil %></em>
						<span class="right light-text"><i class="mdi mdi-lock"></i></span>
					</div>
				</li>
				<li>
					<div class="item-basic-profile">
						<span class="icon-data-basic"><i class="mdi mdi-account-key"></i></span>
						<em><%- identificacion_usuario %></em>
						<span class="right light-text"><i class="mdi mdi-lock"></i></span>
					</div>
				</li>
			<% } %>
		</ul>
		<% if(owner) { %>
			<br>
			<em class="text-md light-text">Los campos marcados con (<i class="mdi mdi-lock"></i>) no son visibles al público y son de uso exclusivo para programas y convocatorias.</em>
		<% } %>
	</div>
</script>