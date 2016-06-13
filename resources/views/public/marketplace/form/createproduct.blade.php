{{--*/ //dd(App\Entidad::getEntitysList()); /*--}}
@if (Auth::check())
	{!! Form::open(array('route' => null, 'data-abide' => '', 'id' => 'form-create-product')) !!}
		<div class="row">
			<div class="tablet-6 columns">
				<label for="nombre_producto">
					Seleccione una empresa
				</label>
				<select name="entidad_usuario" class="chosen-select-deselect" data-placeholder="Seleccione una empresa">
					<option value=""></option>
					@foreach( App\Entidad::getEntitysList() as $entity)
						<option value="{{ $entity->key }}">{{ $entity->value }}
						</option>
					@endforeach
				</select>
			</div>
			<div class="tablet-6 columns">
				<label for="nombre_producto">
					<span class="required-star">*</span>
					Nombre
				</label>
				<input type="text" name="nombre_producto" value="" placeholder="Nombre del producto" required data-abide-validator="maxLength" data-maxlen="60">
			</div>
		</div>

		<div class="row">
			<div class="tablet-2 columns">
				<label for="puntos_producto">
					Puntos
				</label>
				<input type="text" name="puntos_producto" value="" placeholder="Puntos del producto" pattern="number_positive" class="spinner-quantity">
			</div>
			<div class="tablet-2 columns">
				<label for="precio_producto">
					Precio
				</label>
				<input type="text" name="precio_producto" value="" placeholder="Precio del producto" pattern="number_positive" class="spinner-currency">
			</div>
			<div class="tablet-2 columns">
				<label for="cantidad_producto">
					Unidades
				</label>
				<input type="text" name="cantidad_producto" value="" placeholder="Unidades del producto" pattern="number_positive" class="spinner-quantity no-change">
			</div>
			<div class="tablet-3 columns">
				<label for="codigo_categoria_producto">
					<span class="required-star">*</span>
					Categoría
				</label>
				<select name="codigo_categoria_producto" class="chosen-select" required data-placeholder="Seleccione una categoria">
					<option value=""></option>
					@foreach( App\CategoriaProducto::getCategories() as $key => $value)
						<option value="{{ $key }}" 'selected': '' >{{ $value }}</option>
					@endforeach
				</select>
			</div>
			<div class="tablet-3 columns">
				<label for="codigo_clase_producto">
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
		</div>

		<div class="row">
			<div class="tablet-6 columns">
				<label for="imagen_producto">
					<span class="required-star">*</span>
					Imagen principal
				</label>
				<small class="description-field-form">Elige una imagen principal para publicar tu producto.</small>
				<div id="product-main-image" class="image-area-drop" >
					<img src="{{ config('tuproyecto.no_image') }}" alt="">
					<a href="#" id="btn-upload-img-product" class="change-image-produt"><i class="mdi mdi-plus"></i></a>
				</div>
				<input type="hidden" name="imagen_producto" id="imagen_producto" value="" required>
				<small class="error">Agrega una imagen para tu producto</small>
			</div>
			<div class="tablet-6 columns">
				<label for="">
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
				<label for="resumen_productoss">
					<span class="required-star">*</span>
					Descripción breve
				</label>
				<textarea name="resumen_producto" rows="5" placeholder="Describe tu producto" required data-abide-validator="maxLength" data-maxlen="200"></textarea>
			</div>

			<div class="tablet-6 columns">
				<label for="descripcion_producto">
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
