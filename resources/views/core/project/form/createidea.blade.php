<div id="modal-create-idea" class="reveal-modal-form medium clearfix" data-reveal data-options="animation:'fade';">
	{{-- Title modal --}}
	<div class="title-modal-top">
		<h6 class="inner-title-modal text-center">Crea una idea</h6>
	</div>
	{{-- Content modal --}}
	<div class="content-modal">
		<div id="content-idea-creating" class="row collapse">
			<div class="small-12 columns">
				{!! Form::open(array('route' => null, 'data-abide' => '', 'id' => 'form-create-idea')) !!}
					<div class="row">
						<div class="small-12 columns">
							<label for="nombre_usuario" class="text-center">Nombre de tu idea</label>
							<small class="description-field-form text-center">Usa un nombre llamativo, fácil de recordar.</small>
							{!! Form::text('nombre_usuario', null, array(
								'placeholder' => 'Nombre de tu idea',
								'required' => 'required',
								'data-abide-validator' => 'maxLength',
								'data-maxlen' => '80'
							)) !!}
						</div>
					</div>

					<div class="row">
						<div class="small-12 columns">
							<label for="biografia_usuario" class="text-center">Resumen de tu idea</label>
							<small class="description-field-form text-center">Esta es una descripción corta que se usará en la vista previa de tu idea y en redes sociales</small>
							{!! Form::textarea('biografia_usuario', null, array(
								'rows' => '3',
								'placeholder' => 'Describe aquí tu idea',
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
					{!! Form::hidden('codigo_clase_emprendimiento', App\ClaseEmprendimiento::getClass('idea'),array('id'=>'codigo_clase_emprendimiento',"class"=>"form-control")) !!}
				{!! Form::close() !!}
			</div>
		</div>
	</div>
	{{-- Footer modal --}}
	{{-- <div class="footer-modal hidesoft"></div> --}}
	<a class="close content-close close-reveal-modal">&#215;</a>
</div>
