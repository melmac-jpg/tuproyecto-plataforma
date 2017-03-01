@extends('layout.core.layout')

@section('content')
<div id="terms-section" class="wrapper-signin">
	<div class="row">
		<div class="small-12 columns">
			<div id="terms-content" class="inner-signin panel-info">
				<div class="row">
					{{-- Alerts --}}
					@if($errors->terms->first())
						<div data-alert class="alert-box-tp alert" style="display:block">
							<i class="icon-alert"></i>
							<span>{{ $errors->terms->first() }}</span>
							<a href="#" class="close">&times;</a>
						</div>
					@endif
					<div class="small-12 tablet-11 tablet-centered columns">
						<div class="content-terms-inner">
							{!! Form::open(array('route' => 'step.compromiso.store', 'class' => 'form', 'data-abide' => '')) !!}

								<div class="row">
									<div class="small-12 columns">
										<div class="wrap-icon-terms text-center">
											<span class="terms-circle circle-reflex-bottom">
												<i class="mdi mdi-file-document"></i>
											</span>
										</div>
										<div class="wrap-description-terms text-center">
											<p class="text-center text-md lighter-text">Aceptación carta de compromiso Reto 3</p>
										</div>
										<div class="wrap-description-terms text-center">
											<p class="text-center text-md lighter-text">Tatiana Pérez,<a href="{{ URL::route('step.compromiso.show',['compromiso' => $id_commitment])}}" target='_blank'> descarga y lee la carta de compromiso</a>. Si estás de acuerdo con lo pactado acepta las condicionespara tener acceso a los servicios</p>
										</div>
									</div>
								</div>
								<div class="row">
									<div class="small-12 tablet-4 tablet-centered columns">
										{!! Form::submit('ACEPTAR CARTA DE COMPROMISO', ['class' => 'button xmedium sky-blue expand btn-shadow radius']) !!}
									</div>
								</div>
							</div>
						{!! Form::close() !!}
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@stop
