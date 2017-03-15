{{-- ----------------- --}}
{{-- Editing templates --}}
{{-- ----------------- --}}
<script type="text/template" id="edit-project-industry-form-tpl">
	{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-edit-project-industry') ) !!}
		<div class="row">
			<div class="small-12 columns input-field">
				<select name="codigo_categoria_proyecto" required data-placeholder="Seleccione una categoria" placeholder="Seleccione una categoria">
					<option value="" disabled selected>Seleccione una categoria</option>
					@foreach( App\CategoriaProyecto::getCategoriesList() as $category)
						<option value="{{ $category->key }}" <%- codigo_categoria_proyecto == '{{ $category->key }}' ? 'selected': ''%> >{{ $category->value }}</option>
					@endforeach
				</select>
				<label>Categorias:</label>
			</div>
		</div>

		<div class="row">
			<div class="columns tablet-4 tablet-offset-8">
				{!! Form::submit('Guardar', array('class' => 'button tiny expand sky-blue btn-shadow radius')) !!}
			</div>
		</div>
	{!! Form::close() !!}
</script>


{{-- --------------------------- --}}
{{-- for edit sections templates --}}
{{-- --------------------------- --}}
<script type="text/template" id="info-industry-project-tpl">
	<p class="edit-field" data-dropdown="drop-edit-form-alt" aria-controls="drop-edit-form-alt" data-options="align:right" aria-expanded="false" data-edit-template="industry-project">>
		<span class="text-sm dark-text"><%- nombre_categoria_proyecto %><%= (_.isUndefined(nombre_categoria_proyecto) || _.isNull(nombre_categoria_proyecto)) && owner ? '<span class="edit-no-result project-top-info-item text-dmd">Categoria...</span>' : '' %></span>
		<button class="edit-field-button vtop"><i class="mdi mdi-pencil"></i></button>
	<p>
</script>
