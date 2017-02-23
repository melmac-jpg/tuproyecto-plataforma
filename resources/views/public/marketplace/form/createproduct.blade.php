@if (Auth::check())
	{!! Form::open(array('route' => null, 'data-abide' => '', 'id' => 'form-create-product')) !!}
		<div class="row">
			<div class="tablet-3 columns input-field">
				<select id="entidad_usuario" name="entidad_usuario" class="" required data-placeholder="Elige una empresa" placeholder="Elige una empresa">
					<option value="" disabled selected>Elige una empresa</option>
					@foreach(App\Entidad::getEntitysList() as $entity)
						<option value="{{ $entity->key }}">{{ $entity->value }}</option>
					@endforeach
				</select>
				<label>Empresa:</label>
			</div>
			<div class="tablet-3 columns input-field">
				<select id="modalidad_prestacion_servicio" name="modalidad_prestacion_servicio" class="" required data-placeholder="Elige una modalidad" placeholder="Elige una modalidad">
					<option value="" disabled selected>Elige una modalidad</option>
					<option value="1">Virtual</option>
					<option value="2">Semipresencial</option>
					<option value="3">Presencial</option>
				</select>
				<label>Modalidad:</label>
			</div>
			<div class="tablet-6 columns input-field">
				<input type="text" name="nombre_producto" id="nombre_producto" value="" required class="validate" >
				<label for="nombre_producto">Nombre</label>
			</div>
		</div>

		<div class="row">
			<div class="tablet-2 columns input-field">
				<input type="text" name="puntos_producto" id="puntos_producto" value="" placeholder="Puntos del producto" class="spinner-quantity">
				<label for="puntos_producto">Puntos:</label>
			</div>
			<div class="tablet-2 columns input-field">
				<input type="text" name="precio_producto" id="precio_producto" value="" placeholder="Precio del producto" class="currency-mask-cop">
				<label for="precio_producto">Precio:</label>
			</div>
			<div class="tablet-2 columns input-field">
				<input type="text" name="cantidad_producto" id="cantidad_producto" value="" placeholder="Unidades del producto" class="spinner-quantity">
				<label for="cantidad_producto">Unidades:</label>
			</div>
			<div class="tablet-2 columns input-field">
				<select id="codigo_categoria_prod_insti" name="codigo_categoria_prod_insti" class="" required data-placeholder="Seleccione una categoria" placeholder="Seleccione una categoria">
					<option value="" disabled selected>Seleccione una categoria</option>
					@foreach( App\CategoriaProducto::getCategories() as $key => $value)
						<option value="{{ $key }}" 'selected': '' >{{ $value }}</option>
					@endforeach
				</select>
				<label>Categoría:</label>
			</div>
			<div class="tablet-2 columns input-field">
				<select id="codigo_clase_producto" name="codigo_clase_producto" class="" required data-placeholder="Seleccione clasificación" placeholder="Seleccione clasificación">
					<option value="" disabled selected>Seleccione clasificación</option>
					@foreach( App\ClaseProducto::getClassProductList() as $key => $value)
						<option value="{{ $key }}" 'selected': ''>{{ $value }}</option>
					@endforeach
				</select>
				<label>Clasificación:</label>
			</div>
			<div class="small-2 columns input-field">
				<input name="domicilio_producto" id="domicilio_producto" type="checkbox" value="true" class="filled-in">
				<label for="domicilio_producto" class="thin-text">Envío Domicilio</label>
			</div>
		</div>

		<div class="row">
			<div class="tablet-6 columns">
				<label>Imagen principal:</label>
				<small class="description-field-form">Elige una imagen principal para publicar tu producto.</small>
				<div id="product-main-image" class="wrapper-image-edit image-area-drop product-img-main">
					{{-- Render image template--}}
				</div>
			</div>
			<div class="tablet-6 columns">
				<label>Galería de imágenes:</label>
				<small class="description-field-form">Elige varias imágenes para mostrar una vista más detallada de tu producto.</small>
				<ul id="product-gallery-edit" class="mobile-block-grid-2 tablet-block-grid-3">
					{{-- Render attachments products --}}
				</ul>
			</div>
		</div>

		<div class="row">
			<div class="tablet-6 columns input-field">
				<textarea required name="resumen_producto" id="resumen_producto" cols="50" rows="4" pattern="min_char_textarea" class="materialize-textarea validate" data-abide-validator="maxWords" data-maxlen="200"></textarea>
				<label for="resumen_producto">Describe tu producto</label>
			</div>

			<div class="tablet-6 columns">
				<label for="resumen_producto">Descripción Detallada</label>
				<div class="textarea-post-discussion">
					<textarea name="descripcion_producto" rows="2" placeholder="Descripción" pattern="max_char_textarea" class="wysiwyg-single-without-link"></textarea>
				</div>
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
