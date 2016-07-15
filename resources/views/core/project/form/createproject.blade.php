<div id="modal-create-project" class="reveal-modal-form medium clearfix" data-reveal data-options="animation:'fade';">
	{{-- Title modal --}}
	<div class="title-modal-top">
		<h3 class="inner-title-modal text-center">Crea un emprendimiento</h3>
	</div>
	{{-- Content modal --}}
	<div class="content-modal">
		<div id="content-project-creating" class="row collapse">
			<div class="small-12 columns">
				{!! Form::open(array('route' => null, 'data-abide' => '', 'id' => 'form-create-project')) !!}
					{{--*/ $stages = App\EtapaProyecto::getStages(); /*--}}
					@if(isset($stages) && count($stages) > 0)
					<div class="row">
						<div class="small-12 columns">
							<h4 class="inner-title-modal text-center sky-blue-text">¿En qué etapa te encuentras?</h4>
							<ul class="small-block-grid-{{count($stages)}} list-stages-check text-center" data-equalizer="stages-equalizer-prj">
								@foreach ($stages as $stage)
									<li>
										{!! Form::radio('codigo_etapa_proyecto', $stage->codigo_etapa_proyecto, true, array(
											'id' => "stage-project-{$stage->codigo_etapa_proyecto}"
										)) !!}
										<label for="stage-project-{{$stage->codigo_etapa_proyecto}}" class="check-stage sky-blue-text">
											<div class="item-phase-project" data-equalizer-watch="stages-equalizer-prj">
												<div class="content-icon-phase">
													<i class="icon {{{$stage->icono_etapa_proyecto}}}"></i>
													<span class="title-phase">{{{ $stage->nombre_etapa_proyecto }}}</span>
												</div>
												<small class="description-phase">{{{ $stage->descripcionetapa_proyecto }}}</small>
											</div>
										</label>
									</li>
								@endforeach
							</ul>
						</div>
					</div>
					@endif

					<div class="row">
						<div class="tablet-12 columns text-center">
							<label for="nombre_usuario" class="text-center sky-blue-text">Nombre de tu emprendimiento</label>
							<small class="description-field-form text-center">Usa un nombre llamativo, fácil de recordar.</small>
							{!! Form::text('nombre_usuario', null, array(
								'placeholder' => 'Nombre de tu proyecto',
								'required' => 'required',
								'data-abide-validator' => 'maxLength',
								'data-maxlen' => '80'
							)) !!}
						</div>
					</div>

					<div class="row">
						<div class="tablet-12 columns text-center">
							<label for="biografia_usuario" class="text-center sky-blue-text">Resumen de tu emprendimiento</label>
							<small class="description-field-form text-center">Esta es una descripción corta que se usará en la vista previa de tu emprendimiento y en redes sociales</small>
							{!! Form::textarea('biografia_usuario', null, array(
								'rows' => '3',
								'placeholder' => 'Describe aquí tu proyecto',
								'required' => 'required',
								'data-abide-validator' => 'maxWords',
								'data-maxlen' => '200'
							)) !!}
						</div>
					</div>

					<div class="row">
						<div class="small-12 medium-5 medium-centered columns">
							{!! Form::submit('Crear', array('class' => 'button medium expand sky-blue btn-shadow radius')) !!}
						</div>
					</div>
					{!! Form::hidden('codigo_clase_emprendimiento',App\ClaseEmprendimiento::getClass('entrepreneurship'),array('id'=>'codigo_clase_emprendimiento',"class"=>"form-control")) !!}
				{!! Form::close() !!}
			</div>
		</div>
	</div>
	{{-- Footer modal --}}
	{{-- <div class="footer-modal hidesoft"></div> --}}
	<a class="close content-close close-reveal-modal">&#215;</a>
</div>

