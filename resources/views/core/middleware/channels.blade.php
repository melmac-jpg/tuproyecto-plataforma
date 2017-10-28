@extends('core.middleware.steps', ['step' => 'channels'])

@section('step')

	<section id="social-community-channels" class="content active">
		<div class="row col-equal-height">
			<div class="small-12 tablet-4 columns">
				<div class="registration-process-border">
					<div class="reg-process-info-box">
						<small class="reg-process-info-steps">PASO 4 DE 4</small>
						<h5 class="reg-process-info-title">Elige los círculos de tu interés</h5>
						<p class="reg-process-info-text">Los canales son espacios que están diseñados para segmentar el contenido y los intereses de los usuarios. Selecciona los canales que te generen interés y obtendrás contenido segmentado.</p>
					</div>
				</div>
			</div>
			<div class="small-12 tablet-8 columns">
				{!! Form::open(array('route' => null, 'data-abide' => '', 'id' => 'form-user-channels')) !!}
					<div class="reg-content-box">
						<div class="medium-12 columns">
							<h6 class="channels-list-heading">Categoría 1</h6>
							<ul class="mobile-block-grid-1 tablet-block-grid-2 medium-block-grid-2 channels-list-group">
								<li>
									<div class="channel-item-box">
										<input type="checkbox" id="item-1">
										<label for="item-1">Agroindustria</label>
									</div>
								</li>

								<li>
									<div class="channel-item-box">
										<input type="checkbox" id="item-2">
										<label for="item-2">Agroindustria</label>
									</div>
								</li>

								<li>
									<div class="channel-item-box">
										<input type="checkbox" id="item-3">
										<label for="item-3">Agroindustria</label>
									</div>
								</li>

								<li>
									<div class="channel-item-box">
										<input type="checkbox" id="item-4">
										<label for="item-4">Agroindustria</label>
									</div>
								</li>
							</ul>
							<h6 class="channels-list-heading">Categoría 2</h6>
							<ul class="mobile-block-grid-1 tablet-block-grid-2 medium-block-grid-2 channels-list-group">
								<li>
									<div class="channel-item-box">
										<input type="checkbox" id="item-1">
										<label for="item-1">Agroindustria</label>
									</div>
								</li>

								<li>
									<div class="channel-item-box">
										<input type="checkbox" id="item-2">
										<label for="item-2">Agroindustria</label>
									</div>
								</li>

								<li>
									<div class="channel-item-box">
										<input type="checkbox" id="item-3">
										<label for="item-3">Agroindustria</label>
									</div>
								</li>

								<li>
									<div class="channel-item-box">
										<input type="checkbox" id="item-4">
										<label for="item-4">Agroindustria</label>
									</div>
								</li>
							</ul>
							<h6 class="channels-list-heading">Otros</h6>
							<ul class="mobile-block-grid-1 tablet-block-grid-2 medium-block-grid-2 channels-list-group">
								<li>
									<div class="channel-item-box">
										<input type="checkbox" id="item-1">
										<label for="item-1">Agroindustria</label>
									</div>
								</li>

								<li>
									<div class="channel-item-box">
										<input type="checkbox" id="item-2">
										<label for="item-2">Agroindustria</label>
									</div>
								</li>

								<li>
									<div class="channel-item-box">
										<input type="checkbox" id="item-3">
										<label for="item-3">Agroindustria</label>
									</div>
								</li>

								<li>
									<div class="channel-item-box">
										<input type="checkbox" id="item-4">
										<label for="item-4">Agroindustria</label>
									</div>
								</li>
							</ul>

							<div class="row">
								<div class="small-12 columns">
									<input type="submit" class="registration-next-email-button right button small radius btn-resetc" value="FINALIZAR">
								</div>
							</div>
						</div>
					</div>
				{!! Form::close() !!}
			</div>
		</div>
	</section>

@stop
