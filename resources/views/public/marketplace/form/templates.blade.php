<script type="text/template" id="edit-product-name-form-tpl">

	{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-edit-infobasic-product') ) !!}

		<div class="row">
			<div class="columns small-12">
				<input type="text" name="nombre_producto" value="<%- nombre_producto %>" placeholder="Nombre" required>
			</div>
		</div>
		<div class="row">
			<div class="columns tablet-3 tablet-offset-9">
				{!! Form::submit('Guardar', array('class' => 'button tiny expand sky-blue btn-shadow radius')) !!}
			</div>
		</div>
	{!! Form::close() !!}
</script>