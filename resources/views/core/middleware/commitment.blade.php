@extends('layout.core.layout')

@section('content')
<div id="commitment-section" class="wrapper-signin persistent-section">
	<div class="row">
		<div class="small-12 columns">
			<div id="commitment-content" class="inner-signin panel-content">

				<div class="row">
					<div class="small-12 tablet-11 tablet-centered columns">
						<div class="wrap-icon-persistent text-center">
							<span class="persistent-circle circle-reflex-bottom">
								<i class="mdi mdi-file-document"></i>
							</span>
						</div>

						<div class="wrap-description-persistent text-center">
							<h5 class="text-center clean-header gray-dark-text">Aceptación carta de compromiso Reto 3</h5>
						</div>
					</div>
				</div>

				{!! Form::open(array('route' => 'step.compromiso.store', 'class' => 'form', 'data-abide' => '')) !!}
					<div class="content-persistent-inner">
						<div class="row">
							<div class="small-11 tablet-8 medium-7 tablet-centered columns">
								<div class="wrap-description-persistent text-center">
									<p class="text-center text-dmd normal-text"><strong>Tatiana Pérez,</strong><a href="{{ URL::route('step.compromiso.show',['compromiso' => $id_commitment])}}" target='_blank'> descarga y lee la carta de compromiso</a>. Si estás de acuerdo con lo pactado acepta las condicionespara tener acceso a los servicios</p>
								</div>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="small-12 text-center">
							{!! Form::submit('Aceptar Carta De Compromiso', ['class' => 'button xmedium sky-blue btn-shadow radius btn-bold']) !!}
						</div>
					</div>
				{!! Form::close() !!}

			</div>
		</div>
	</div>
</div>
@stop
