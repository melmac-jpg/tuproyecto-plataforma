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
		<% if(!_.isUndefined(entidad_usuario) && !_.isNull(entidad_usuario)){ %>
			<div class="row">
				<select name="entidad_usuario" class="chosen-select-deselect" data-placeholder="Seleccione una empresa">
					<option value=""></option>
					@foreach( App\Entidad::getEntitysList() as $entity)
						<option value="{{ $entity->key }}" <%- entidad_usuario == '{{ $entity->key }}' ? 'selected': ''%> >{{ $entity->value }}</option>
					@endforeach
				</select>
			</div>	
		<% } %>	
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
			<div class="columns small-12">
				<select name="codigo_categoria_prod_insti" class="chosen-select-deselect" required data-placeholder="Seleccione una categoria">
					<option value=""></option>
					@foreach( App\CategoriaProducto::getCategories() as $key => $value)
						<option value="{{ $key }}" <%- codigo_categoria_prod_insti == '{{ $key }}' ? 'selected': ''%> >{{ $value }}</option>
					@endforeach
				</select>
			</div>
		</div>
		<div class="row">		
			<div class="columns small-12">
				<select name="codigo_clase_producto" class="chosen-select" required data-placeholder="Seleccione clase de producto">
					<option value=""></option>
					@foreach( App\ClaseProducto::getClassProductList() as $key => $value)
						<option value="{{ $key }}" <%- codigo_clase_producto == '{{ $key }}' ? 'selected': ''%> >{{ $value }}</option>
					@endforeach
				</select>
			</div>
		</div>
		<div class="row">
			<div class="columns small-12">
				<input type="text" name="precio_producto" value="<%- precio_producto %>" placeholder="Precio del producto" pattern="number_positive" class="spinner-currency" required>
			</div>
		</div>
		<div class="row">
			<div class="columns small-12">
				<input type="text" name="cantidad_producto" id="quantity-buy" value="<%- cantidad_producto %>" class="spinner-quantity no-change" required pattern="greater_than_zero" />
			</div>
		</div>

		<div class="row">
			<div class="columns small-12">
				<input type="checkbox" name="domicilio_producto" id="domicilio_producto" placeholder="envío domicilio" <%- domicilio_producto == true ? 'checked' : '' %> >
				<span>Envío Domicilio</span>
			</div>
		</div>

		<div class="row">
			<div class="columns tablet-3 tablet-offset-9">
				{!! Form::submit('Guardar', array('class' => 'button tiny expand sky-blue btn-shadow radius')) !!}
			</div>
		</div>
	{!! Form::close() !!}
</script>

<script type="text/template" id="edit-product-description-form-tpl">

	{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-edit-description-product') ) !!}
		<div class="row">
			<div class="small-12 columns">
				<div class="textarea-post-discussion clearfix">
					<textarea placeholder="Comenta aquí" required="required" name="descripcion_producto" id="descripcion_producto" cols="50" rows="2" pattern="max_char_textarea" class="wysiwyg-single"><%- descripcion_producto %></textarea>
					<small class="error">El campo esta vació o tiene muy pocos caracteres</small>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="columns tablet-3 tablet-offset-9">
				{!! Form::submit('Guardar', array('class' => 'button tiny expand sky-blue btn-shadow radius')) !!}
			</div>
		</div>
	{!! Form::close() !!}
</script>