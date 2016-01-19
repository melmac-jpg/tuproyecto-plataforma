@if (Auth::check())
	{!! Form::open(array('route' => null, 'data-abide' => '', 'id' => 'form-create-product')) !!}
		<div class="row">
			<div class="small-12 columns">
				<label for="resumen_proyecto">
					<span class="required-star">*</span>
					Emprendimiento
				</label>
				<select name="codigo_proyecto" id="codigo_proyecto" class="chosen-select" required data-placeholder="Elige un proyecto." placeholder="Elige un proyecto">
					<option value=""></option>
					@foreach( App\Proyecto::getProyectsUser() as $key => $value)
						<option value="{{ $key }}">{{ $value }}</option>
					@endforeach
				</select>
			</div>
		</div>

		<div class="row">
			<div class="small-6 columns">
				<label for="resumen_proyecto">
					<span class="required-star">*</span>
					Título
				</label>
				<input type="text" name="nombre_producto" value="" placeholder="Nombre del producto" required>
			</div>

			<div class="small-6 columns">
				<label for="precio_producto">
					<span class="required-star">*</span>
					Precio
				</label>
				<input type="text" name="precio_producto" value="" placeholder="Precio del producto" pattern="number" required>
			</div>
		</div>

		<div class="row">
			<div class="small-6 columns">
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
			<div class="small-6 columns">
				<label for="codigo_privacidad_contenido">
					<span class="required-star">*</span>
					Privacidad
				</label>
				<select name="codigo_privacidad_contenido" class="chosen-select" required data-placeholder="Seleccione privacidad...">
					<option value=""></option>
					@foreach( App\PrivacidadContenido::getPrivaciesContent() as $key => $value)
						<option value="{{ $key }}">{{ $value }}</option>
					@endforeach
				</select>
			</div>
		</div>

		<div class="row">
			<div class="small-6 columns">
				<label for="resumen_productoss">
					<span class="required-star">*</span>
					Resumen
				</label>
				<textarea name="resumen_producto" rows="2" placeholder="Describe tu producto" required data-abide-validator="maxLength" data-maxlen="200"></textarea>
			</div>
			<div class="small-6 columns">
				<label for="codigo_clase_producto">
					<span class="required-star">*</span>
					Clasificacaión
				</label>
				<select name="codigo_clase_producto" class="chosen-select" required data-placeholder="Seleccione privacidad...">
					<option value=""></option>
					@foreach( App\ClaseProducto::getClassProductList() as $key => $value)
						<option value="{{ $key }}" 'selected': ''>{{ $value }}</option>
					@endforeach
				</select>
			</div>
		</div>

		<div class="row">
			<div class="small-6 columns">
				<label for="imagen_producto">
					<span class="required-star">*</span>
					Imagen principal
				</label>
				<small class="description-field-form">Elige una imagen principal para publicar tu producto.</small>
				<div id="product-main-image" class="image-area-drop" >
					<img src="<%- 'imagen_producto' %>" alt="<%- 'nombre_producto' %>">
					<a href="#" id="btn-upload-img-product" class="change-image-produt"><i class="mdi mdi-plus"></i></a>
				</div>
				<input type="hidden" name="imagen_producto" id="imagen_producto" value="<%- 'imagen_producto' %>">
			</div>
			<div class="small-6 columns">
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
			<div class="small-12 columns">
				<label for="descripcion_producto">
					<span class="required-star">*</span>
					Descripción Detalla
				</label>
				<textarea name="descripcion_producto" rows="2" placeholder="Descripción" required data-abide-validator="maxLength" data-maxlen="200"></textarea>
			</div>
		</div>

		<div class="row">
			<div class="tablet-2 columns small-offset-8">
				<a href="<%- Route.route('marketplace.index') %>" class="button secondary white btn-shadow tiny expand">Cancelar</a>
			</div>
			<div class="tablet-2 columns text-right">
				<input type="submit" value="Crear" class="button tiny expand">
			</div>
		</div>
	{!! Form::close() !!}
@else
	@include('public.unauth', array('message' => Lang::get('forum.unauth.theme')))
@endif
