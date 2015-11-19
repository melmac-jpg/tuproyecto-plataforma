<script type="text/template" id="edit-user-name-form-tpl">

	{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-edit-user-name') ) !!}

		<div class="row">
			<div class="columns small-12">
				<input type="text" name="nombre_usuario" value="<%- nombre_usuario %>" placeholder="Nombre" required>
			</div>
		</div>

		<div class="row">
			<div class="columns small-6">
				<input type="text" name="primer_apellido_usuario" value="<%- primer_apellido_usuario %>" placeholder="Primer apellido" required>
			</div>
			<div class="columns small-6">
				<input type="text" name="segundo_apellido_usuario" value="<%- segundo_apellido_usuario %>" placeholder="Segundo apellido">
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
				<input type="text" name="profesion_usuario" value="<%- profesion_usuario %>" placeholder="Titulo profesional" required>
			</div>
		</div>

		<div class="row">
			<div class="columns small-6">
				<select name="codigo_ciudad" class="chosen-select-deselect" required data-placeholder="Seleccione una ubicación">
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
		<div class="row col-equal-height">
			<div class="small-11 columns">
				<textarea name="biografia_usuario" rows="3" class="edit-field-text" required data-abide-validator="maxLength" data-maxlen="235" ><%- biografia_usuario %></textarea>
			</div>
			<div class="small-1 columns">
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
				<select name="genero_usuario" class="chosen-select-nosearch" required data-placeholder="Seleccione genero">
					<option value=""></option>
					@foreach( App\Usuario::$gender as $key => $value)
						<option value="{{ $key }}" <%- genero_usuario == '{{ $key }}' ? 'selected': ''%> >{{ $value }}</option>
					@endforeach
				</select>
			</div>
			<div class="columns small-6">
				<select name="estado_civil" class="chosen-select-nosearch" required data-placeholder="Seleccione estado civil">
					<option value=""></option>
					@foreach( App\Usuario::$maritalStatus as $key => $value)
						<option value="{{ $key }}" <%- estado_civil == '{{ $key }}' ? 'selected': ''%> >{{ $value }}</option>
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
			<li>
				<input name="investor" id="investor" type="checkbox" value="investor" class="role-check investor" data-abide-validator="onChecked" data-relchecks="role-check" <%- investor ? 'checked="checked"' : '' %> >
				<label for="investor">
					<span class="circle-role investor circle-reflex-bottom small icon-30">
						<i class="mdi mdi-auto-fix"></i>
					</span>
					<span class="rol-name text-md">Inversionista</span>
					<i class="icon-rol-check mdi mdi-24"></i>
				</label>
			</li>
			<li>
				<input name="entrepreneur" id="entrepreneur" type="checkbox" value="entrepreneur" class="role-check entrepreneur" data-abide-validator="onChecked" data-relchecks="role-check" <%- entrepreneur ? 'checked="checked"' : '' %> >
				<label for="entrepreneur">
					<span class="circle-role entrepreneur circle-reflex-bottom small icon-30">
						<i class="mdi mdi-lightbulb"></i>
					</span>
					<span class="rol-name text-md">Emprendedor</span>
					<i class="icon-rol-check mdi mdi-24"></i>
				</label>
			</li>
			<li>
				<input name="mentor" id="mentor" type="checkbox" value="mentor" class="role-check mentor" data-abide-validator="onChecked" data-relchecks="role-check" <%- mentor ? 'checked="checked"' : '' %> >
				<label for="mentor">
					<span class="circle-role mentor circle-reflex-bottom small icon-30">
						<i class="mdi mdi-tie"></i>
					</span>
					<span class="rol-name text-md">Mentor</span>
					<i class="icon-rol-check mdi mdi-24"></i>
				</label>
			</li>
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
		<div class="row col-equal-height">
			<div class="small-11 columns">
				<textarea name="experiencia_usuario" rows="3" class="edit-field-text" required><%- experiencia_usuario %></textarea>
			</div>
			<div class="small-1 columns">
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
