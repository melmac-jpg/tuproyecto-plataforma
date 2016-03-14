<div id="modal-create-group" class="reveal-modal-form medium clearfix" data-reveal data-options="animation:'fade';">
	{{-- Title modal --}}
	<div class="title-modal-top">
		<h6 class="inner-title-modal text-center">Crea un grupo</h6>
	</div>
	{{-- Content modal --}}
	<div class="content-modal">
		<div id="content-group-creating" class="row collapse">
			<div class="small-12 columns">
				{!! Form::open(array('route' => null, 'data-abide' => '', 'id' => 'form-create-group')) !!}
					<div class="row">
						<div class="small-12 columns">
							<label for="nombre_proyecto" class="text-center">Tipo Grupo</label>
							<small class="description-field-form text-center">Selecciona un tipo de grupo.</small>
							<select name="codigo_categoria_clase_espacio" class="chosen-select" data-placeholder="Seleccione tipo" required>
								<option value=""></option>
								@foreach( App\CategoriaClaseEspacio::getCategoryClassSpace(App\ClaseEmprendimiento::getClass('group')) as $key => $value)
									<option value="{{ $value->codigo_categoria_clase_espacio }}">{{ $value->nombre_categoria_clase_espacio }}</option>
								@endforeach
							</select>
						</div>
					</div>
					<div class="row">
						<div class="small-12 columns">
							<label for="nombre_proyecto" class="text-center">Nombre de tu grupo</label>
							<small class="description-field-form text-center">Usa un nombre llamativo, fácil de recordar.</small>
							{!! Form::text('nombre_proyecto', null, array(
								'placeholder' => 'Nombre de tu grupo',
								'required' => 'required',
								'data-abide-validator' => 'maxLength',
								'data-maxlen' => '80'
							)) !!}
						</div>
					</div>

					<div class="row">
						<div class="small-12 columns">
							<label for="resumen_proyecto" class="text-center">Resumen de tu grupo</label>
							<small class="description-field-form text-center">Esta es una descripción corta que se usará en la vista previa de tu grupo y en redes sociales</small>
							{!! Form::textarea('resumen_proyecto', null, array(
								'rows' => '3',
								'placeholder' => 'Describe aquí tu grupo',
								'required' => 'required',
								'data-abide-validator' => 'maxWords',
								'data-maxlen' => '200'
							))!!}
						</div>
					</div>

					<div class="row">
						<div class="small-12 medium-5 medium-centered columns">
							{!! Form::submit('Crear', array('class' => 'button medium expand inst-bgcolor inst-color')) !!}
						</div>
					</div>
					{!! Form::hidden('codigo_clase_emprendimiento', App\ClaseEmprendimiento::getClass('group'),array('id'=>'codigo_clase_emprendimiento',"class"=>"form-control")) !!}
				{!! Form::close() !!}
			</div>
		</div>
	</div>
	{{-- Footer modal --}}
	{{-- <div class="footer-modal hidesoft"></div> --}}
	<a class="close content-close close-reveal-modal">&#215;</a>
</div>
