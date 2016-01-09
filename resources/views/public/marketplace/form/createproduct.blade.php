@if (Auth::check())
	{!! Form::open(array('route' => null, 'data-abide' => '', 'id' => 'form-create-product')) !!}
		<div class="row">
			<div class="small-12 columns">
				<label for="resumen_proyecto">
					<span class="required-star">*</span>
					Emprendimiento
				</label>
				{!! Form::select('codigo_proyecto', ['' => Lang::get('app.default.select')] + App\Proyecto::getProyectsUser(), '',
					array(
						'class' => 'chosen-select',
						'required' => 'required',
						'data-placeholder' => 'Elige un proyecto.'
					))
				!!}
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
				<label for="codigo_privacidad_producto">
					<span class="required-star">*</span>
					Privacidad
				</label>
				<select name="codigo_privacidad_producto" class="chosen-select" required data-placeholder="Seleccione privacidad...">
					<option value=""></option>
					@foreach( App\PrivacidadContenido::getPrivaciesContent() as $key => $value)
						<option value="{{ $key }}" 'selected': ''>{{ $value }}</option>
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