@if (Auth::check())
	{!! Form::open(array('route' => null, 'data-abide' => '', 'id' => 'form-create-promotion')) !!}
		<div class="row">
			<div class="mobile-12 columns">
				<label>Imagen principal:</label>
				<small class="description-field-form">Elige una imagen principal para publicar tu promoción.</small>
				<div id="promotion-main-image" class="wrapper-image-edit image-area-drop product-img-main">
					{{-- Render image template--}}
				</div>
			</div>
		</div>
		<br>
		<div class="row col-equal-height valign-center">
			<div class="tablet-6 columns input-field">
				<select id="codigo_clase_producto" name="codigo_clase_producto" class="" required data-placeholder="Seleccione clasificación" placeholder="Seleccione clasificación">
					<option value="" disabled selected>Seleccione clasificación</option>
					@foreach( App\ClaseProducto::getClassProductList() as $key => $value )
						<option value="{{ $key }}">{{ $value }}</option>
					@endforeach
				</select>
				<label>Clasificación:</label>
			</div>
			<div class="tablet-6 columns input-field">
				<select name="codigo_grupo_usuario" id="codigo_grupo_usuario" class="browser-default choice-select-autocomplete change-choice" data-ajax--url="<%= window.Misc.urlFull( Route.route('marketplace.index') ) %>" data-initial-value="" data-list="true" data-placeholder="Seleccione un producto" placeholder="Seleccione un producto">
				</select>
				<label>Producto:</label>
			</div>
		</div>

		<div class="row">
			<div class="tablet-12 columns input-field">
				<input type="text" name="nombre_producto" id="nombre_producto" value="" required class="validate" >
				<label for="nombre_producto">Nombre</label>
			</div>
		</div>

		<div class="row">
			<div class="tablet-6 columns input-field">
				<input type="text" name="fecha_inicio_promocion" id="fecha_inicio_promocion" value="" required pattern="date" class="datepk" data-abide-ignore>
				<label for="fecha_inicio_promocion">Fecha inicio</label>
			</div>
			<div class="tablet-6 columns input-field">
				<input type="text" name="fecha_fin_promocion" id="fecha_fin_promocion" value="" required pattern="date" class="datepk" data-abide-ignore>
				<label for="fecha_fin_promocion">Fecha fin</label>
			</div>
		</div>

		<div class="row">
			<div class="tablet-12 columns input-field">
				<textarea required name="resumen_producto" id="resumen_producto" cols="50" rows="4" class="materialize-textarea validate" data-abide-validator="maxWords" data-maxlen="200"></textarea>
				<label for="resumen_producto">Describe tu promoción</label>
			</div>
		</div>

		<div class="save-section">
			<div class="row">
				<div class="tablet-2 tablet-offset-4 columns">
					<a href="<%- Route.route('marketplace.index') %>" class="button white btn-shadow xmedium expand radius">Cancelar</a>
				</div>
				<div class="tablet-2 columns text-right end">
					<input type="submit" value="Guardar" class="button xmedium sky-blue btn-shadow expand radius">
				</div>
			</div>
		</div>
	{!! Form::close() !!}

@else
	@include('public.unauth', array('message' => Lang::get('forum.unauth.theme')))
@endif
