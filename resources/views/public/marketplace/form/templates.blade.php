<script type="text/template" id="edit-product-basic-form-tpl">

	{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-edit-infobasic-product') ) !!}

		<div class="row">
			<div class="columns small-12">
				<input type="text" name="nombre_producto" value="<%- nombre_producto %>" placeholder="Nombre" required>
			</div>
		</div>
		<div class="row">
			<div class="small-11 columns">
				<textarea name="resumen_producto" rows="3" class="edit-field-text" required data-abide-validator="maxLength" data-maxlen="235" ><%- resumen_producto %></textarea>
			</div>
		</div>

		<div class="row">
			<div class="columns tablet-3 tablet-offset-9">
				{!! Form::submit('Guardar', array('class' => 'button tiny expand sky-blue btn-shadow radius')) !!}
			</div>
		</div>
	{!! Form::close() !!}
</script>

<script type="text/template" id="edit-product-infoclassification-form-tpl">

	{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-edit-infoclassification-product') ) !!}
		<div class="row">
			<div class="columns small-6">
				<select name="codigo_ciudad" class="chosen-select-deselect" required data-placeholder="Seleccione una categoria">
					<option value=""></option>
					@foreach( App\CategoriaProducto::getCategoriesList() as $category)
						<option value="{{ $category->key }}" <%- codigo_categoria_producto == '{{ $category->key }}' ? 'selected': ''%> >{{ $category->value }}</option>
					@endforeach
				</select>
			</div>
		</div>
	{!! Form::close() !!}
</script>