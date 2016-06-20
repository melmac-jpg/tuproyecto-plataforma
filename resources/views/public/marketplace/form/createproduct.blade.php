@if (Auth::check())
	{!! Form::open(array('route' => null, 'data-abide' => '', 'id' => 'form-create-product')) !!}
		<div class="row">
			<div class="tablet-6 columns">
				<label for="entidad_usuario" class="title-product-purchase sky-blue-text">Seleccione una empresa</label>

				<select name="entidad_usuario" class="chosen-select-deselect" data-placeholder="Seleccione una empresa">
					<option value=""></option>
					@foreach( App\Entidad::getEntitysList() as $entity)
						<option value="{{ $entity->key }}">{{ $entity->value }}
						</option>
					@endforeach
				</select>
			</div>
			<div class="tablet-6 columns">
				<label for="nombre_producto" class="title-product-purchase sky-blue-text">
					<span class="required-star">*</span>
					Nombre
				</label>
				<input type="text" name="nombre_producto" value="" placeholder="Nombre del producto" required data-abide-validator="maxLength" data-maxlen="60">
			</div>
		</div>

		<div class="row">
			<div class="tablet-2 columns">
				<label for="puntos_producto" class="title-product-purchase sky-blue-text">
					Puntos
				</label>
				<input type="text" name="puntos_producto" value="" placeholder="Puntos del producto" pattern="number_positive" class="spinner-quantity">
			</div>
			<div class="tablet-2 columns">
				<label for="precio_producto" class="title-product-purchase sky-blue-text">
					Precio
				</label>
				<input type="text" name="precio_producto" value="" placeholder="Precio del producto" pattern="number_positive" class="spinner-currency">
			</div>
			<div class="tablet-2 columns">
				<label for="cantidad_producto" class="title-product-purchase sky-blue-text">
					Unidades
				</label>
				<input type="text" name="cantidad_producto" value="" placeholder="Unidades del producto" pattern="number_positive" class="spinner-quantity no-change">
			</div>
			<div class="tablet-2 columns">
				<label for="codigo_categoria_prod_insti" class="title-product-purchase sky-blue-text">
					<span class="required-star">*</span>
					Categoría
				</label>
				<select name="codigo_categoria_prod_insti" class="chosen-select" required data-placeholder="Seleccione una categoria">
					<option value=""></option>
					@foreach( App\CategoriaProducto::getCategories() as $key => $value)
						<option value="{{ $key }}" 'selected': '' >{{ $value }}</option>
					@endforeach
				</select>
			</div>
			<div class="tablet-2 columns">
				<label for="codigo_clase_producto" class="title-product-purchase sky-blue-text">
					<span class="required-star">*</span>
					Clasificación
				</label>
				<select name="codigo_clase_producto" class="chosen-select" required data-placeholder="Seleccione clasificación...">
					<option value=""></option>
					@foreach( App\ClaseProducto::getClassProductList() as $key => $value)
						<option value="{{ $key }}" 'selected': ''>{{ $value }}</option>
					@endforeach
				</select>
			</div>
			<div class="tablet-2 columns centered">
				<label for="domicilio_producto" class="title-product-purchase sky-blue-text">
					Envío Domicilio
				</label>
				<div class="small-12 tablet-4 tablet-centered columns">
					{!! Form::checkbox('domicilio_producto', 'true', false, ['id' => 'domicilio_producto']) !!}
				</div>	
			</div>
		</div>

		<div class="row">
			<div class="tablet-6 columns">
				<label for="imagen_producto" class="title-product-purchase sky-blue-text">
					<span class="required-star">*</span>
					Imagen principal
				</label>
				<small class="description-field-form">Elige una imagen principal para publicar tu producto.</small>
				<div id="product-main-image" class="wrapper-image-edit image-area-drop product-img-main">
					{{-- Render image template--}}
				</div>
			</div>
			<div class="tablet-6 columns">
				<label for="" class="title-product-purchase sky-blue-text">
					Galería de imágenes
				</label>
				<small class="description-field-form">Elige varias imágenes para mostrar una vista más detallada de tu producto.</small>
				<ul id="product-gallery-edit" class="tablet-block-grid-3">
					{{-- Render attachments products --}}
				</ul>
			</div>
		</div>

		<div class="row">
			<div class="tablet-6 columns">
				<label for="resumen_productos" class="title-product-purchase sky-blue-text">
					<span class="required-star">*</span>
					Descripción breve
				</label>
				<textarea name="resumen_producto" rows="5" placeholder="Describe tu producto" required data-abide-validator="maxLength" data-maxlen="200"></textarea>
			</div>

			<div class="tablet-6 columns">
				<label for="descripcion_producto" class="title-product-purchase sky-blue-text">
					Descripción Detalla
				</label>
				<div class="textarea-post-discussion">
					<textarea name="descripcion_producto" rows="2" placeholder="Descripción" pattern="max_char_textarea" class="wysiwyg-single"></textarea>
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
